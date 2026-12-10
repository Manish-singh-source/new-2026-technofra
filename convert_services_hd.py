from pathlib import Path
from PIL import Image

root = Path(r"D:\xampp\htdocs\Technofra-demo\new-2026-technofra")
images = [
    "assets/images/service/service/service-s1",
    "assets/images/service/service/service-s2",
    "assets/images/service/service/service-s3",
    "assets/images/service/service/service-s4",
    "assets/images/service/service/service-s5",
    "assets/images/service/ser19-4",
    "assets/images/service/ser19-6",
]

for name in images:
    source = root / f"{name}.png"
    output = root / f"{name}.webp"

    if not source.exists():
        print(f"Missing: {source}")
        continue

    with Image.open(source) as original:
        image = original.convert(
            "RGBA" if "A" in original.getbands()
            or "transparency" in original.info else "RGB"
        )

        image.save(output, "WEBP", quality=95, method=6)

    print(
        f"{output.name}: "
        f"{source.stat().st_size / 1024:.1f} KB -> "
        f"{output.stat().st_size / 1024:.1f} KB"
    )
