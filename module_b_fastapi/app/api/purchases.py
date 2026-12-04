from datetime import datetime, timedelta
from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.ext.asyncio import AsyncSession
from sqlalchemy import select
from sqlalchemy.orm import selectinload
import hashlib

from app.database import get_db
from app.models.user import User
from app.models.recipe import Recipe, Step
from app.models.purchase import Purchase, StepCompletion
from app.api.deps import get_current_user

router = APIRouter(tags=["Purchases"])


@router.post("/purchase", status_code=201)
async def create_purchase(
    data: dict,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    recipe_id = data.get("recipe_id")
    recipe = await db.get(Recipe, recipe_id)

    if not recipe or recipe.deleted_at:
        raise HTTPException(status_code=404, detail={"message": "Recipe not found"})

    if float(recipe.price) <= 0:
        raise HTTPException(status_code=400, detail={"message": "This recipe is free"})

    existing = await db.execute(
        select(Purchase).where(
            Purchase.user_id == user.id,
            Purchase.recipe_id == recipe_id,
            Purchase.status == "paid",
        )
    )
    if existing.scalar_one_or_none():
        raise HTTPException(status_code=409, detail={"message": "Recipe already purchased"})

    purchase = Purchase(
        user_id=user.id,
        recipe_id=recipe_id,
        total_amount=recipe.price,
        status="pending",
        expires_at=datetime.utcnow() + timedelta(minutes=1),
    )
    db.add(purchase)
    await db.flush()

    webhook_url = "http://localhost:8000/webhook"
    payment_link = f"http://localhost:8000/public/pay?order_id={purchase.id}&url={webhook_url}"

    return {
        "purchase_id": purchase.id,
        "status": purchase.status,
        "payment_link": payment_link,
        "expires_at": purchase.expires_at.isoformat() + "Z",
    }


@router.get("/purchases")
async def list_purchases(
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    result = await db.execute(
        select(Purchase)
        .options(selectinload(Purchase.recipe).selectinload(Recipe.images))
        .where(Purchase.user_id == user.id)
        .order_by(Purchase.created_at.desc())
    )
    purchases = result.scalars().all()

    items = []
    for p in purchases:
        r = p.recipe
        default = next((i for i in r.images if i.is_default), r.images[0] if r.images else None)
        items.append({
            "id": p.id,
            "recipe": {
                "id": r.id,
                "title": r.title,
                "price": r.price,
                "default_image": (default.thumbnail or default.path) if default else None,
            },
            "total_amount": p.total_amount,
            "status": p.status,
            "paid_at": p.paid_at.isoformat() if p.paid_at else None,
            "expires_at": p.expires_at.isoformat() if p.expires_at else None,
            "created_at": p.created_at.isoformat(),
        })
    return items


@router.get("/purchase/{purchase_id}")
async def get_purchase(
    purchase_id: int,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    result = await db.execute(
        select(Purchase)
        .options(
            selectinload(Purchase.recipe).selectinload(Recipe.steps),
            selectinload(Purchase.recipe).selectinload(Recipe.images),
        )
        .where(Purchase.id == purchase_id, Purchase.user_id == user.id)
    )
    purchase = result.scalar_one_or_none()
    if not purchase:
        raise HTTPException(status_code=404, detail={"message": "Purchase not found"})

    completions = await db.execute(
        select(StepCompletion).where(
            StepCompletion.purchase_id == purchase.id,
            StepCompletion.user_id == user.id,
        )
    )
    completed_ids = {c.step_id: c for c in completions.scalars().all()}

    recipe = purchase.recipe
    return {
        "id": purchase.id,
        "recipe": {
            "id": recipe.id,
            "title": recipe.title,
            "description": recipe.description,
            "price": recipe.price,
            "difficulty": recipe.difficulty,
            "cooking_time": recipe.cooking_time,
            "formatted_time": recipe.formatted_time,
            "steps": [
                {
                    "id": s.id,
                    "title": s.title,
                    "description": s.description,
                    "order": s.order,
                    "is_completed": s.id in completed_ids,
                    "completed_at": completed_ids[s.id].completed_at.isoformat() if s.id in completed_ids else None,
                }
                for s in recipe.steps
            ],
        },
        "status": purchase.status,
        "paid_at": purchase.paid_at.isoformat() if purchase.paid_at else None,
        "created_at": purchase.created_at.isoformat(),
    }


@router.get("/purchase/{purchase_id}/progress")
async def purchase_progress(
    purchase_id: int,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    result = await db.execute(
        select(Purchase)
        .options(selectinload(Purchase.recipe).selectinload(Recipe.steps))
        .where(Purchase.id == purchase_id, Purchase.user_id == user.id)
    )
    purchase = result.scalar_one_or_none()
    if not purchase:
        raise HTTPException(status_code=404, detail={"message": "Purchase not found"})

    completions = await db.execute(
        select(StepCompletion).where(
            StepCompletion.purchase_id == purchase.id,
            StepCompletion.user_id == user.id,
        )
    )
    completed = {c.step_id: c for c in completions.scalars().all()}
    steps = purchase.recipe.steps

    return {
        "purchase_id": purchase.id,
        "recipe_id": purchase.recipe_id,
        "recipe_title": purchase.recipe.title,
        "total_steps": len(steps),
        "completed_steps": len(completed),
        "steps": [
            {
                "id": s.id,
                "title": s.title,
                "order": s.order,
                "completed": s.id in completed,
                "completed_at": completed[s.id].completed_at.isoformat() if s.id in completed else None,
            }
            for s in steps
        ],
    }


@router.post("/steps/{step_id}/complete")
async def complete_step(
    step_id: int,
    data: dict,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    recipe_id = data.get("recipe_id")
    completed = data.get("completed", True)

    purchase = await db.execute(
        select(Purchase).where(
            Purchase.user_id == user.id,
            Purchase.recipe_id == recipe_id,
            Purchase.status == "paid",
        )
    )
    purchase = purchase.scalar_one_or_none()
    if not purchase:
        raise HTTPException(status_code=403, detail={"message": "Forbidden for you"})

    step = await db.get(Step, step_id)
    if not step or step.recipe_id != recipe_id:
        raise HTTPException(status_code=404, detail={"message": "Step not found"})

    if completed:
        existing = await db.execute(
            select(StepCompletion).where(
                StepCompletion.user_id == user.id,
                StepCompletion.step_id == step_id,
                StepCompletion.purchase_id == purchase.id,
            )
        )
        if not existing.scalar_one_or_none():
            db.add(StepCompletion(
                user_id=user.id,
                step_id=step_id,
                purchase_id=purchase.id,
                completed_at=datetime.utcnow(),
            ))
            await db.flush()
    else:
        result = await db.execute(
            select(StepCompletion).where(
                StepCompletion.user_id == user.id,
                StepCompletion.step_id == step_id,
                StepCompletion.purchase_id == purchase.id,
            )
        )
        comp = result.scalar_one_or_none()
        if comp:
            await db.delete(comp)
            await db.flush()

    return {
        "success": True,
        "message": "Step marked as completed",
        "step": {
            "id": step.id,
            "title": step.title,
            "completed": completed,
            "completed_at": datetime.utcnow().isoformat() + "Z" if completed else None,
        },
    }


@router.post("/webhook")
async def webhook(data: dict, db: AsyncSession = Depends(get_db)):
    """purchase_id приходит как MD5 от реального id заказа."""
    md5_hash = data.get("purchase_id")
    status = data.get("status")

    if not md5_hash or not status:
        raise HTTPException(status_code=422, detail={"message": "Invalid fields"})

    result = await db.execute(select(Purchase))
    purchase = None
    for p in result.scalars().all():
        if hashlib.md5(str(p.id).encode()).hexdigest() == md5_hash:
            purchase = p
            break

    if not purchase:
        raise HTTPException(status_code=404, detail={"message": "Purchase not found"})

    if purchase.status == "paid":
        raise HTTPException(status_code=409, detail={"message": "Recipe already purchased"})

    if purchase.status == "failed":
        raise HTTPException(
            status_code=408,
            detail={"message": "You cannot purchase an order if a payment error occurs"},
        )

    if purchase.expires_at and datetime.utcnow() > purchase.expires_at:
        purchase.status = "expired"
        await db.flush()
        raise HTTPException(status_code=419, detail={"message": "Time is left"})

    if status == "paid":
        purchase.status = "paid"
        purchase.paid_at = datetime.utcnow()
    else:
        purchase.status = "failed"

    await db.flush()
    return {"message": "Success"}
