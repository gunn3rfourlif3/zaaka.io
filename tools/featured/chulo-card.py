"""Chulo featured card -> brand/chulo-featured.png and .jpg (1600x1000).

A capture of the live chulo.africa hero, the same approach as the Cofifi card:
the landing page is the public face of the product, so the portfolio card shows
it rather than an interpretation of it.

The crop keeps the whole navigation bar (the Chulo wordmark included) and the
whole phone mock, and trims the page's own empty band below the hero so the
card does not read as a mistake. The amounts in the mock are sample figures and
the page itself labels them as such -- nothing in the card claims real traction.

    pip install playwright pillow && playwright install chrome
    python3 tools/featured/chulo-card.py
"""
import pathlib
from PIL import Image
from playwright.sync_api import sync_playwright

ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT  = ROOT / "brand"
RAW  = OUT / ".chulo-hero-raw.png"          # intermediate; not committed

URL   = "https://chulo.africa"
SHOT  = {"width": 1600, "height": 1000}      # 16:10, the work grid's aspect
SCALE = 2                                    # capture at 2x, downsample for sharp text
CROP  = (120, 0, 3080, 1850)                 # in 2x pixels; 2960x1850 is also 16:10

with sync_playwright() as p:
    b = p.chromium.launch(channel="chrome", args=["--no-sandbox"])
    ctx = b.new_context(viewport=SHOT, device_scale_factor=SCALE)
    pg = ctx.new_page()
    pg.goto(URL, wait_until="networkidle", timeout=60_000)
    pg.wait_for_timeout(2_500)               # let the hero's entrance animation settle
    pg.screenshot(path=RAW)
    b.close()

card = Image.open(RAW).crop(CROP).resize((SHOT["width"], SHOT["height"]), Image.LANCZOS)
card.save(OUT / "chulo-featured.png", optimize=True)
card.save(OUT / "chulo-featured.jpg", quality=78, optimize=True, progressive=True)
RAW.unlink()
print("wrote", OUT / "chulo-featured.jpg")

# Quality 78 keeps the file inside the 46-100 KB band the other project cards
# sit in (site-review-2026-12.md). Raise it only if the gradient banding in the
# hero becomes visible at full width.
