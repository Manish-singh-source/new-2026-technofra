from pathlib import Path
from PIL import Image

source = Path("assets/images/bg/banner_crm2.png")
output = Path("assets/images/bg/banner_crm2.webp")

with Image.open(source) as original:
    image = original.convert("RGB")

    # Preserve original resolution: 864 x 1821
    image.save(
        output,
        "WEBP",
        quality=95,
        method=6
    )

before = source.stat().st_size / 1024
after = output.stat().st_size / 1024

print(f"Original: {before:.2f} KB")
print(f"WebP: {after:.2f} KB")
print(f"Reduction: {(1-after/before)*100:.1f}%")
print(f"Dimensions: {image.size}")
