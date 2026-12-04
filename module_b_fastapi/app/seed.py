"""Seed-скрипт: пользователи, категории, ингредиенты, рецепты."""
import asyncio
from passlib.context import CryptContext
from sqlalchemy import select

from app.database import AsyncSessionLocal, engine, Base
from app.models.user import User
from app.models.recipe import Category, Ingredient, Recipe, Step

pwd = CryptContext(schemes=["bcrypt"], deprecated="auto")


async def seed():
    async with engine.begin() as conn:
        await conn.run_sync(Base.metadata.create_all)

    async with AsyncSessionLocal() as db:
        # Пользователи
        for email, password, role, name in [
            ("admin@champ2026.lan", "champ2026", "admin", "Admin"),
            ("user@champ2026.lan", "Champ2026", "user", "Test User"),
        ]:
            exists = await db.execute(select(User).where(User.email == email))
            if not exists.scalar_one_or_none():
                db.add(User(
                    name=name,
                    email=email,
                    password_hash=pwd.hash(password),
                    role=role,
                ))

        await db.flush()

        # Категории
        cats = {}
        for name in ["Первые блюда", "Вторые блюда", "Салаты", "Десерты", "Выпечка"]:
            exists = await db.execute(select(Category).where(Category.name == name))
            cat = exists.scalar_one_or_none()
            if not cat:
                cat = Category(name=name)
                db.add(cat)
                await db.flush()
            cats[name] = cat

        # Ингредиенты
        ings = {}
        for title, unit in [
            ("Свекла", "шт"), ("Картофель", "шт"), ("Морковь", "шт"),
            ("Лук", "шт"), ("Говядина", "кг"), ("Рис", "кг"),
            ("Курица", "кг"), ("Сметана", "л"), ("Мука", "кг"),
        ]:
            exists = await db.execute(select(Ingredient).where(Ingredient.title == title))
            ing = exists.scalar_one_or_none()
            if not ing:
                ing = Ingredient(title=title, unit=unit)
                db.add(ing)
                await db.flush()
            ings[title] = ing

        # Рецепт Борщ
        admin = (await db.execute(select(User).where(User.email == "admin@champ2026.lan"))).scalar_one()
        exists = await db.execute(select(Recipe).where(Recipe.title == "Борщ"))
        if not exists.scalar_one_or_none():
            borscht = Recipe(
                title="Борщ",
                description="Классический украинский борщ с говядиной, свеклой и сметаной. Насыщенный вкус и аромат домашнего супа.",
                cooking_time=120,
                difficulty="средне",
                price=0,
                category_id=cats["Первые блюда"].id,
                user_id=admin.id,
            )
            db.add(borscht)
            await db.flush()

            borscht.ingredients.extend([ings["Свекла"], ings["Картофель"], ings["Морковь"], ings["Лук"], ings["Говядина"]])

            for i, (t, d) in enumerate([
                ("Подготовка", "Промыть мясо, очистить овощи."),
                ("Бульон", "Сварить бульон из говядины 1–1.5 часа."),
                ("Овощи", "Натереть свеклу, нарезать картофель."),
                ("Варка", "Добавить овощи в бульон, варить 30 минут."),
                ("Подача", "Подавать со сметаной и зеленью."),
            ], 1):
                db.add(Step(recipe_id=borscht.id, title=t, description=d, order=i))

        # Рецепт Плов
        exists = await db.execute(select(Recipe).where(Recipe.title == "Плов"))
        if not exists.scalar_one_or_none():
            plov = Recipe(
                title="Плов",
                description="Ароматный узбекский плов с говядиной, морковью и рисом. Готовится в казане по традиционному рецепту.",
                cooking_time=90,
                difficulty="средне",
                price=350.00,
                category_id=cats["Вторые блюда"].id,
                user_id=admin.id,
            )
            db.add(plov)
            await db.flush()
            plov.ingredients.extend([ings["Рис"], ings["Говядина"], ings["Морковь"], ings["Лук"]])
            db.add(Step(recipe_id=plov.id, title="Зирвак", description="Обжарить мясо с луком и морковью.", order=1))
            db.add(Step(recipe_id=plov.id, title="Рис", description="Добавить рис, залить водой, томить до готовности.", order=2))

        await db.commit()
        print("✅ Seed completed")


if __name__ == "__main__":
    asyncio.run(seed())
