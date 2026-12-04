from datetime import datetime
from sqlalchemy import String, Text, Integer, ForeignKey, Boolean, Float, DateTime, Table, Column
from sqlalchemy.orm import Mapped, mapped_column, relationship
from app.database import Base

recipe_ingredients = Table(
    "recipe_ingredients",
    Base.metadata,
    Column("recipe_id", ForeignKey("recipes.id", ondelete="CASCADE"), primary_key=True),
    Column("ingredient_id", ForeignKey("ingredients.id", ondelete="CASCADE"), primary_key=True),
    Column("quantity", String(50), nullable=True),
    Column("unit", String(20), nullable=True),
)

class Category(Base):
    __tablename__ = "categories"

    id: Mapped[int] = mapped_column(primary_key=True)
    name: Mapped[str] = mapped_column(String(40), unique=True)

    recipes = relationship("Recipe", back_populates="category")

class Ingredient(Base):
    __tablename__ = "ingredients"

    id: Mapped[int] = mapped_column(primary_key=True)
    title: Mapped[str] = mapped_column(String(20), unique=True)
    unit: Mapped[str] = mapped_column(String(10))

    recipes = relationship("Recipe", secondary=recipe_ingredients, back_populates="ingredients")

class Recipe(Base):
    __tablename__ = "recipes"

    id: Mapped[int] = mapped_column(primary_key=True)
    title: Mapped[str] = mapped_column(String(20))
    description: Mapped[str] = mapped_column(Text)
    cooking_time: Mapped[int] = mapped_column(Integer)  # minutes
    difficulty: Mapped[str] = mapped_column(String(20))
    price: Mapped[float] = mapped_column(Float, default=0)
    category_id: Mapped[int] = mapped_column(ForeignKey("categories.id"))
    user_id: Mapped[int] = mapped_column(ForeignKey("users.id"))
    deleted_at: Mapped[datetime | None] = mapped_column(DateTime, nullable=True)
    created_at: Mapped[datetime] = mapped_column(DateTime, default=datetime.utcnow)

    category = relationship("Category", back_populates="recipes")
    user = relationship("User", back_populates="recipes")
    images = relationship("RecipeImage", back_populates="recipe", cascade="all, delete-orphan")
    steps = relationship("Step", back_populates="recipe", cascade="all, delete-orphan", order_by="Step.order")
    ingredients = relationship("Ingredient", secondary=recipe_ingredients, back_populates="recipes")

    @property
    def formatted_time(self) -> str:
        m = self.cooking_time
        if m < 60:
            return f"{m} минут"
        h, mins = divmod(m, 60)
        if mins == 0:
            return f"{h} час" if h == 1 else f"{h} часа" if h < 5 else f"{h} часов"
        return f"{h} час {mins} минут" if h == 1 else f"{h} часа {mins} минут"

class RecipeImage(Base):
    __tablename__ = "recipe_images"

    id: Mapped[int] = mapped_column(primary_key=True)
    recipe_id: Mapped[int] = mapped_column(ForeignKey("recipes.id", ondelete="CASCADE"))
    path: Mapped[str] = mapped_column(String(500))
    thumbnail: Mapped[str | None] = mapped_column(String(500), nullable=True)
    is_default: Mapped[bool] = mapped_column(Boolean, default=False)

    recipe = relationship("Recipe", back_populates="images")

class Step(Base):
    __tablename__ = "steps"

    id: Mapped[int] = mapped_column(primary_key=True)
    recipe_id: Mapped[int] = mapped_column(ForeignKey("recipes.id", ondelete="CASCADE"))
    title: Mapped[str] = mapped_column(String(40))
    description: Mapped[str] = mapped_column(String(255))
    order: Mapped[int] = mapped_column(Integer, default=1)

    recipe = relationship("Recipe", back_populates="steps")
