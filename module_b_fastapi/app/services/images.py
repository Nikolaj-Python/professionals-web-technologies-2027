"""Обработка изображений: миниатюра 350x200 + водяной знак."""
import os
import uuid
from io import BytesIO
from PIL import Image, ImageDraw, ImageFont


def process_image(
    content: bytes,
    recipe_id: int,
    title: str,
    upload_dir: str,
    existing_path: str | None = None,
) -> tuple[str, str]:
    """
    Сохраняет оригинал и создаёт миниатюру 350x200 (contain)
    с водяным знаком (название рецепта) в правом нижнем углу.
    Возвращает (path, thumbnail_path).
    """
    recipe_dir = os.path.join(upload_dir, str(recipe_id))
    os.makedirs(recipe_dir, exist_ok=True)

    if existing_path:
        path = existing_path
    else:
        filename = f"{uuid.uuid4().hex}.jpg"
        path = os.path.join(recipe_dir, filename)
        img = Image.open(BytesIO(content)).convert("RGB")
        img.save(path, "JPEG", quality=90)

    # Миниатюра 350x200 contain
    img = Image.open(path).convert("RGB")
    img.thumbnail((350, 200), Image.Resampling.LANCZOS)

    # Холст 350x200
    canvas = Image.new("RGB", (350, 200), (30, 30, 30))
    x = (350 - img.width) // 2
    y = (200 - img.height) // 2
    canvas.paste(img, (x, y))

    # Водяной знак
    draw = ImageDraw.Draw(canvas)
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 14)
    except Exception:
        font = ImageFont.load_default()

    text = title[:30]
    bbox = draw.textbbox((0, 0), text, font=font)
    tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
    # Полупрозрачный фон
    draw.rectangle([350 - tw - 12, 200 - th - 10, 350, 200], fill=(0, 0, 0))
    draw.text((350 - tw - 6, 200 - th - 6), text, fill=(255, 255, 255), font=font)

    thumb_name = f"thumb_{uuid.uuid4().hex}.webp"
    thumb_path = os.path.join(recipe_dir, thumb_name)
    canvas.save(thumb_path, "WEBP", quality=80)

    return path, thumb_path
