from fastapi import APIRouter, Depends, HTTPException, Query
from sqlalchemy.ext.asyncio import AsyncSession
from sqlalchemy import select
from sqlalchemy.orm import selectinload

from app.database import get_db
from app.models.recipe import Recipe
from app.models.user import User
from app.api.deps import get_current_user
from app.schemas.recipe import RecipeListItem, RecipeDetail

router = APIRouter(prefix="/recipes", tags=["Recipes"])

@router.get("")
async def list_recipes(
    page: int = Query(1, ge=1),
    per_page: int = Query(5, ge=1, le=50),
    category_id: int | None = None,
    difficulty: str | None = None,
    time_min: int | None = None,
    time_max: int | None = None,
    price_min: float | None = None,
    price_max: float | None = None,
    sort: str = "newest_desc",
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    q = select(Recipe).options(selectinload(Recipe.category), selectinload(Recipe.images)).where(Recipe.deleted_at.is_(None))

    if category_id:
        q = q.where(Recipe.category_id == category_id)
    if difficulty:
        q = q.where(Recipe.difficulty == difficulty)
    if time_min is not None:
        q = q.where(Recipe.cooking_time >= time_min)
    if time_max is not None:
        q = q.where(Recipe.cooking_time <= time_max)
    if price_min is not None:
        q = q.where(Recipe.price >= price_min)
    if price_max is not None and price_max > 0:
        q = q.where(Recipe.price <= price_max)

    if sort == "newest_asc":
        q = q.order_by(Recipe.created_at.asc())
    elif sort == "time_asc":
        q = q.order_by(Recipe.cooking_time.asc())
    elif sort == "time_desc":
        q = q.order_by(Recipe.cooking_time.desc())
    else:
        q = q.order_by(Recipe.created_at.desc())

    result = await db.execute(q)
    all_recipes = result.scalars().all()
    total = len(all_recipes)
    start = (page - 1) * per_page
    items = all_recipes[start:start + per_page]

    data = []
    for r in items:
        default_img = next((i for i in r.images if i.is_default), r.images[0] if r.images else None)
        data.append({
            "id": r.id,
            "title": r.title,
            "description": r.description,
            "cooking_time": r.cooking_time,
            "difficulty": r.difficulty,
            "price": r.price,
            "category": {"id": r.category.id, "name": r.category.name} if r.category else None,
            "default_image": default_img.thumbnail or default_img.path if default_img else None,
            "formatted_time": r.formatted_time,
            "created_at": r.created_at.isoformat(),
        })

    return {
        "current_page": page,
        "data": data,
        "per_page": per_page,
        "total": total,
        "last_page": max(1, (total + per_page - 1) // per_page),
    }

@router.get("/{recipe_id}")
async def get_recipe(
    recipe_id: int,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    q = (
        select(Recipe)
        .options(
            selectinload(Recipe.category),
            selectinload(Recipe.images),
            selectinload(Recipe.steps),
            selectinload(Recipe.ingredients),
        )
        .where(Recipe.id == recipe_id, Recipe.deleted_at.is_(None))
    )
    result = await db.execute(q)
    recipe = result.scalar_one_or_none()

    if not recipe:
        raise HTTPException(status_code=404, detail={"message": "Recipe not found"})

    return {
        "id": recipe.id,
        "title": recipe.title,
        "description": recipe.description,
        "cooking_time": recipe.cooking_time,
        "difficulty": recipe.difficulty,
        "price": recipe.price,
        "category": {"id": recipe.category.id, "name": recipe.category.name} if recipe.category else None,
        "images": [{"id": i.id, "path": i.path, "thumbnail": i.thumbnail, "is_default": i.is_default} for i in recipe.images],
        "ingredients": [{"id": i.id, "title": i.title, "unit": i.unit} for i in recipe.ingredients],
        "steps": [{"id": s.id, "title": s.title, "description": s.description, "order": s.order} for s in recipe.steps],
        "formatted_time": recipe.formatted_time,
        "created_at": recipe.created_at.isoformat(),
    }
