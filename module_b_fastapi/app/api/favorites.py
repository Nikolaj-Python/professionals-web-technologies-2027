from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.ext.asyncio import AsyncSession
from sqlalchemy import select
from sqlalchemy.orm import selectinload

from app.database import get_db
from app.models.user import User
from app.models.recipe import Recipe
from app.models.purchase import Favorite
from app.api.deps import get_current_user

router = APIRouter(prefix="/favorites", tags=["Favorites"])


@router.post("", status_code=201)
async def add_favorite(
    data: dict,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    recipe_id = data.get("recipe_id")
    if not recipe_id:
        raise HTTPException(status_code=422, detail={"message": "Invalid fields", "errors": {"recipe_id": ["Required"]}})

    recipe = await db.get(Recipe, recipe_id)
    if not recipe or recipe.deleted_at:
        raise HTTPException(status_code=404, detail={"message": "Recipe not found"})

    exists = await db.execute(
        select(Favorite).where(Favorite.user_id == user.id, Favorite.recipe_id == recipe_id)
    )
    if exists.scalar_one_or_none():
        raise HTTPException(status_code=409, detail={"message": "Recipe already in favorites"})

    fav = Favorite(user_id=user.id, recipe_id=recipe_id)
    db.add(fav)
    await db.flush()

    return {"success": True, "message": "Recipe added to favorites"}


@router.get("")
async def list_favorites(
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    result = await db.execute(
        select(Favorite)
        .options(selectinload(Favorite.recipe).selectinload(Recipe.images))
        .where(Favorite.user_id == user.id)
        .order_by(Favorite.created_at.desc())
    )
    favorites = result.scalars().all()

    items = []
    for fav in favorites:
        r = fav.recipe
        if not r:
            continue
        default = next((i for i in r.images if i.is_default), r.images[0] if r.images else None)
        items.append({
            "id": r.id,
            "title": r.title,
            "description": r.description,
            "cooking_time": r.cooking_time,
            "difficulty": r.difficulty,
            "price": r.price,
            "default_image": (default.thumbnail or default.path) if default else None,
            "formatted_time": r.formatted_time,
            "favorited_at": fav.created_at.isoformat(),
        })
    return items


@router.delete("/{recipe_id}")
async def remove_favorite(
    recipe_id: int,
    db: AsyncSession = Depends(get_db),
    user: User = Depends(get_current_user),
):
    result = await db.execute(
        select(Favorite).where(Favorite.user_id == user.id, Favorite.recipe_id == recipe_id)
    )
    fav = result.scalar_one_or_none()
    if not fav:
        raise HTTPException(status_code=404, detail={"message": "Favorite not found"})

    await db.delete(fav)
    await db.flush()
    return {"success": True, "message": "Recipe removed from favorites"}
