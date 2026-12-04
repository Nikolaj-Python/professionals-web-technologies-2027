"""Админ-панель на Jinja2 для FastAPI."""
from fastapi import APIRouter, Depends, Request, Form, HTTPException, status, UploadFile, File
from fastapi.responses import RedirectResponse, HTMLResponse
from fastapi.templating import Jinja2Templates
from sqlalchemy.ext.asyncio import AsyncSession
from sqlalchemy import select, func
from sqlalchemy.orm import selectinload
from passlib.context import CryptContext
from typing import Optional
import os

from app.database import get_db
from app.models.user import User
from app.models.recipe import Recipe, Category, Ingredient, RecipeImage
from app.models.purchase import Purchase
from app.services.images import process_image
from app.ws import notify_new_recipe

router = APIRouter(prefix="/admin", tags=["Admin"])
templates = Jinja2Templates(directory="app/templates")
pwd = CryptContext(schemes=["bcrypt"], deprecated="auto")
ADMIN_COOKIE = "admin_session"
UPLOAD_DIR = "uploads/recipes"
os.makedirs(UPLOAD_DIR, exist_ok=True)


async def get_admin_user(request: Request, db: AsyncSession = Depends(get_db)) -> User | None:
    token = request.cookies.get(ADMIN_COOKIE)
    if not token:
        return None
    try:
        user_id = int(token)
    except ValueError:
        return None
    result = await db.execute(select(User).where(User.id == user_id, User.role == "admin"))
    return result.scalar_one_or_none()


def require_admin(user: User | None):
    if not user:
        raise HTTPException(status_code=status.HTTP_303_SEE_OTHER, headers={"Location": "/admin/login"})


@router.get("/login", response_class=HTMLResponse)
async def login_page(request: Request):
    return templates.TemplateResponse("admin/login.html", {"request": request, "error": None})


@router.post("/login", response_class=HTMLResponse)
async def login_submit(
    request: Request,
    email: str = Form(...),
    password: str = Form(...),
    db: AsyncSession = Depends(get_db),
):
    result = await db.execute(select(User).where(User.email == email, User.role == "admin"))
    user = result.scalar_one_or_none()
    if not user or not pwd.verify(password, user.password_hash):
        return templates.TemplateResponse(
            "admin/login.html",
            {"request": request, "error": "Неправильный логин или пароль"},
            status_code=400,
        )
    resp = RedirectResponse(url="/admin/recipes", status_code=303)
    resp.set_cookie(ADMIN_COOKIE, str(user.id), httponly=True, max_age=86400)
    return resp


@router.get("/logout")
async def logout():
    resp = RedirectResponse(url="/admin/login", status_code=303)
    resp.delete_cookie(ADMIN_COOKIE)
    return resp


@router.get("/", response_class=HTMLResponse)
async def admin_index(request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    return RedirectResponse(url="/admin/recipes", status_code=303)


@router.get("/recipes", response_class=HTMLResponse)
async def recipes_list(
    request: Request,
    page: int = 1,
    difficulty: str | None = None,
    sort: str = "newest_desc",
    db: AsyncSession = Depends(get_db),
):
    user = await get_admin_user(request, db)
    require_admin(user)

    q = select(Recipe).options(selectinload(Recipe.category)).where(Recipe.deleted_at.is_(None))
    if difficulty:
        q = q.where(Recipe.difficulty == difficulty)
    if sort == "time_asc":
        q = q.order_by(Recipe.cooking_time.asc())
    elif sort == "time_desc":
        q = q.order_by(Recipe.cooking_time.desc())
    elif sort == "newest_asc":
        q = q.order_by(Recipe.created_at.asc())
    else:
        q = q.order_by(Recipe.created_at.desc())

    result = await db.execute(q)
    all_recipes = result.scalars().all()
    per_page = 5
    total = len(all_recipes)
    items = all_recipes[(page - 1) * per_page : page * per_page]

    return templates.TemplateResponse("admin/recipes.html", {
        "request": request,
        "recipes": items,
        "page": page,
        "total_pages": max(1, (total + per_page - 1) // per_page),
        "difficulty": difficulty or "",
        "sort": sort,
        "user": user,
    })


@router.get("/recipes/create", response_class=HTMLResponse)
async def recipe_create_form(request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    cats = (await db.execute(select(Category).order_by(Category.name))).scalars().all()
    return templates.TemplateResponse("admin/recipe_create.html", {
        "request": request,
        "categories": cats,
        "user": user,
        "error": None,
    })


@router.post("/recipes/create", response_class=HTMLResponse)
async def recipe_create_submit(
    request: Request,
    title: str = Form(...),
    description: str = Form(...),
    cooking_time: int = Form(...),
    difficulty: str = Form(...),
    price: float = Form(0),
    category_id: int = Form(...),
    images: list[UploadFile] = File(...),
    db: AsyncSession = Depends(get_db),
):
    user = await get_admin_user(request, db)
    require_admin(user)

    cats = (await db.execute(select(Category).order_by(Category.name))).scalars().all()
    error = None
    if len(title) > 20:
        error = "Название не длиннее 20 символов"
    elif not (50 <= len(description) <= 250):
        error = "Описание: 50–250 символов"
    elif len(images) < 2:
        error = "Нужно минимум 2 изображения"

    if error:
        return templates.TemplateResponse("admin/recipe_create.html", {
            "request": request, "categories": cats, "user": user, "error": error,
            "title": title, "description": description, "cooking_time": cooking_time, "price": price,
        }, status_code=400)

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

    # WebSocket-уведомление
    await notify_new_recipe({
        "id": recipe.id,
        "title": recipe.title,
        "description": recipe.description,
    })

    return RedirectResponse(url="/admin/recipes", status_code=303)


@router.get("/categories", response_class=HTMLResponse)
async def categories_list(request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    result = await db.execute(
        select(Category, func.count(Recipe.id).label("cnt"))
        .outerjoin(Recipe, Recipe.category_id == Category.id)
        .group_by(Category.id)
        .order_by(Category.name)
    )
    return templates.TemplateResponse("admin/categories.html", {
        "request": request, "categories": result.all(), "user": user,
    })


@router.post("/categories")
async def category_create(request: Request, name: str = Form(...), db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    exists = await db.execute(select(Category).where(Category.name == name))
    if not exists.scalar_one_or_none():
        db.add(Category(name=name[:40]))
        await db.flush()
    return RedirectResponse(url="/admin/categories", status_code=303)


@router.post("/categories/{cat_id}/delete")
async def category_delete(cat_id: int, request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    cat = await db.get(Category, cat_id)
    if cat:
        count = await db.execute(select(func.count()).select_from(Recipe).where(Recipe.category_id == cat_id))
        if count.scalar() == 0:
            await db.delete(cat)
            await db.flush()
    return RedirectResponse(url="/admin/categories", status_code=303)


@router.get("/ingredients", response_class=HTMLResponse)
async def ingredients_list(request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    result = await db.execute(select(Ingredient).order_by(Ingredient.title))
    return templates.TemplateResponse("admin/ingredients.html", {
        "request": request, "ingredients": result.scalars().all(), "user": user,
    })


@router.post("/ingredients")
async def ingredient_create(
    request: Request, title: str = Form(...), unit: str = Form(...), db: AsyncSession = Depends(get_db),
):
    user = await get_admin_user(request, db)
    require_admin(user)
    exists = await db.execute(select(Ingredient).where(Ingredient.title == title))
    if not exists.scalar_one_or_none():
        db.add(Ingredient(title=title[:20], unit=unit))
        await db.flush()
    return RedirectResponse(url="/admin/ingredients", status_code=303)


@router.post("/ingredients/{ing_id}/delete")
async def ingredient_delete(ing_id: int, request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    ing = await db.get(Ingredient, ing_id)
    if ing:
        await db.delete(ing)
        await db.flush()
    return RedirectResponse(url="/admin/ingredients", status_code=303)


@router.get("/orders", response_class=HTMLResponse)
async def orders_list(request: Request, page: int = 1, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    result = await db.execute(
        select(Purchase).options(selectinload(Purchase.user), selectinload(Purchase.recipe))
        .order_by(Purchase.created_at.desc())
    )
    all_orders = result.scalars().all()
    per_page = 5
    items = all_orders[(page - 1) * per_page : page * per_page]
    return templates.TemplateResponse("admin/orders.html", {
        "request": request, "orders": items, "page": page,
        "total_pages": max(1, (len(all_orders) + per_page - 1) // per_page), "user": user,
    })


@router.post("/orders/{order_id}/delete")
async def order_delete(order_id: int, request: Request, db: AsyncSession = Depends(get_db)):
    user = await get_admin_user(request, db)
    require_admin(user)
    order = await db.get(Purchase, order_id)
    if order and order.status in ("failed", "expired"):
        await db.delete(order)
        await db.flush()
    return RedirectResponse(url="/admin/orders", status_code=303)
