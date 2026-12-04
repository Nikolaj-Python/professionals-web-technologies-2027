from pydantic import BaseModel, Field
from datetime import datetime

class CategoryOut(BaseModel):
    id: int
    name: str
    model_config = {"from_attributes": True}

class IngredientOut(BaseModel):
    id: int
    title: str
    unit: str
    quantity: str | None = None
    model_config = {"from_attributes": True}

class StepOut(BaseModel):
    id: int
    title: str
    description: str
    order: int
    is_completed: bool = False
    completed_at: datetime | None = None
    model_config = {"from_attributes": True}

class ImageOut(BaseModel):
    id: int
    path: str
    thumbnail: str | None
    is_default: bool
    model_config = {"from_attributes": True}

class RecipeListItem(BaseModel):
    id: int
    title: str
    description: str
    cooking_time: int
    difficulty: str
    price: float
    category: CategoryOut | None = None
    default_image: str | None = None
    formatted_time: str
    created_at: datetime
    model_config = {"from_attributes": True}

class RecipeDetail(BaseModel):
    id: int
    title: str
    description: str
    cooking_time: int
    difficulty: str
    price: float
    category: CategoryOut | None = None
    images: list[ImageOut] = []
    ingredients: list[IngredientOut] = []
    steps: list[StepOut] = []
    formatted_time: str
    created_at: datetime
    model_config = {"from_attributes": True}
