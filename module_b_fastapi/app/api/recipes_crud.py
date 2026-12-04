"""Полный CRUD рецептов + WebSocket notify."""
from fastapi import APIRouter, Depends, HTTPException, UploadFile, File, Form
from sqlalchemy.ext.asyncio import AsyncSession
from sqlalchemy import select
from typing import Optional
import os

from app.database import get_db
from app.models.user import User
from app.models.recipe import Recipe, RecipeImage
from app.api.deps import get_current_user
from app.services.images import process_image
from app.ws import notify_new_recipe

router = APIRouter(prefix="/recipes", tags=["Recipes CRUD"])
UPLOAD_DIR = "uploads/recipes"
os.makedirs(UPLOAD_DIR, exist_ok=True)


@router.post("", status_code=201)
async def create_recipe(
    title: str = Form(...),
    description: str = Form(...),
    cooking_time: int = Form(...),
    difficulty: str = Form(...),
    price: float = Form(0),
    category_id: int = Form(...),
    images: list[UploadFile] = File(...),
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    if len(title) > 20:
        raise HTTPException(status_code=422, detail={"message": "Invalid fields", "errors": {"title": ["Max 20 chars"]}})
    if not (50 <= len(description) <= 250):
        raise HTTPException(status_code=422, detail={"message": "Invalid fields", "errors": {"description": ["50-250 chars"]}})
    if len(images) < 2:
        raise HTTPException(status_code=422, detail={"message": "Invalid fields", "errors": {"images": ["Min 2 images"]}})

    recipe = Recipe(
        title=title,
        description=description,
        cooking_time=cooking_time,
        difficulty=difficulty,
        price=price,
        category_id=category_id,
        user_id=user.id,
    )
    db.add(recipe)
    await db.flush()

    for idx, file in enumerate(images):
        content = await file.read()
        path, thumb = process_image(content, recipe.id, recipe.title, UPLOAD_DIR)
        db.add(RecipeImage(
            recipe_id=recipe.id,
            path=path,
            thumbnail=thumb,
            is_default=(idx == 0),
        ))

    await db.flush()

    # Уведомление подписчикам WebSocket
    await notify_new_recipe({
        "id": recipe.id,
        "title": recipe.title,
        "description": recipe.description,
    })

    return {"id": recipe.id, "title": recipe.title, "success": True}


@router.put("/{recipe_id}")
async def update_recipe(
    recipe_id: int,
    title: Optional[str] = Form(None),
    description: Optional[str] = Form(None),
    cooking_time: Optional[int] = Form(None),
    difficulty: Optional[str] = Form(None),
    price: Optional[float] = Form(None),
    category_id: Optional[int] = Form(None),
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    recipe = await db.get(Recipe, recipe_id)
    if not recipe or recipe.deleted_at:
        raise HTTPException(status_code=404, detail={"message": "Recipe not found"})
    if recipe.user_id != user.id:
        raise HTTPException(status_code=403, detail={"message": "Forbidden for you"})

    old_title = recipe.title
    if title is not None:
        recipe.title = title
    if description is not None:
        recipe.description = description
    if cooking_time is not None:
        recipe.cooking_time = cooking_time
    if difficulty is not None:
        recipe.difficulty = difficulty
    if price is not None:
        recipe.price = price
    if category_id is not None:
        recipe.category_id = category_id

    if title and title != old_title:
        result = await db.execute(select(RecipeImage).where(RecipeImage.recipe_id == recipe.id))
        for img in result.scalars().all():
            if os.path.exists(img.path):
                with open(img.path, "rb") as f:
                    content = f.read()
                _, thumb = process_image(content, recipe.id, recipe.title, UPLOAD_DIR, existing_path=img.path)
                img.thumbnail = thumb

    await db.flush()
    return {"success": True, "id": recipe.id}


@router.delete("/{recipe_id}")
async def delete_recipe(
    recipe_id: int,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    recipe = await db.get(Recipe, recipe_id)
    if not recipe or recipe.deleted_at:
        raise HTTPException(status_code=404, detail={"message": "Recipe not found"})
    if recipe.user_id != user.id:
        raise HTTPException(status_code=403, detail={"message": "Forbidden for you"})

    from datetime import datetime
    recipe.deleted_at = datetime.utcnow()
    await db.flush()
    return {"success": True, "message": "Recipe deleted"}
