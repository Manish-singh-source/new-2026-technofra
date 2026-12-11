from PIL import Image
from pathlib import Path

folder = Path("assets/images/hero")
source = folder / "shopify-text-1200-q85.webp"

with Image.open(source) as im:
    for quality in (80, 70):
        output = folder / f"shopify-text-1200-q{quality}-test.webp"

        im.save(
            output,
            format="WEBP",
            quality=quality,
            method=6
        )

        size_kb = output.stat().st_size / 1024
        print(f"Quality {quality}: {size_kb:.2f} KB | {im.size}")
