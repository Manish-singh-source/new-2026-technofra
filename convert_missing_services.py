from pathlib import Path
from PIL import Image

folder = Path(r"D:\xampp\htdocs\Technofra-demo\new-2026-technofra\assets\images\service\service")

for i in range(1, 6):
    source = folder / f"service-s{i}.png"
    output = folder / f"service-s{i}.webp"

    if not source.exists():
        print(f"Missing: {source}")
        continue

    with Image.open(source) as original:
        image = original.convert(
            "RGBA" if "A" in original.getbands()
            or "transparency" in original.info else "RGB"
        )

        image.save(output, "WEBP", quality=82, method=6)

    before = source.stat().st_size / 1024
    after = output.stat().st_size / 1024

    print(f"{output.name}: {before:.1f} KB -> {after:.1f} KB")
