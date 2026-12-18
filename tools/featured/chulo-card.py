"""Chulo featured card -> brand/chulo-featured.png and .jpg (1600x1000).

Built from the live chulo.africa hero rather than drawn from scratch, so the
card carries the product's own type, colour and phone mock -- but summarised
for a portfolio grid, where a full page capture reads as a screenshot of
somebody else's website.

What is changed, and why:

  * the navigation bar is removed -- its links go nowhere from an image;
  * the Chulo logo is lifted out of that bar and set large above the headline,
    so the first thing read is whose product this is;
  * the lead paragraph and the two calls to action are dropped -- a portfolio
    card is not asking anyone to download anything;
  * what stays is the headline, the three claims under it (low-data default,
    tips in three currencies, Android first) and the phone mock.

The amounts in the mock are sample figures and the page's own caption says so;
that caption is kept in frame deliberately.

    pip install playwright pillow && playwright install chrome
    python3 tools/featured/chulo-card.py
"""
import pathlib
from PIL import Image
from playwright.sync_api import sync_playwright

ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT  = ROOT / "brand"
RAW  = OUT / ".chulo-hero-raw.png"           # intermediate; not committed

URL   = "https://chulo.africa"
SIZE  = (1600, 1000)                         # 16:10, the work grid's aspect
SCALE = 2                                    # capture at 2x, downsample for sharp text

SUMMARISE = """() => {
  document.querySelector('nav')?.remove();
  const hero = document.querySelector('#top');
  hero.querySelector('.lead')?.remove();
  hero.querySelector('.ctas')?.remove();

  const col  = hero.querySelector('.wrap > div');
  const mark = document.createElement('div');
  mark.className = 'zk-mark';
  mark.innerHTML = '<svg viewBox="0 0 32 32"><use href="#logo"></use></svg><span>Chulo</span>';
  col.insertBefore(mark, col.firstChild);

  const css = document.createElement('style');
  css.textContent = `
    #top.hero { height:1000px; min-height:1000px; padding:0; display:flex; align-items:center; }
    #top .wrap { height:auto; }
    #top .wrap > div:first-child { max-width:720px; }
    .zk-mark { display:flex; align-items:center; gap:24px; margin:0 0 44px; }
    .zk-mark svg { width:96px; height:96px; display:block; }
    .zk-mark span { font-size:76px; font-weight:700; letter-spacing:-0.02em; line-height:1; color:#F4F1EC; }
    #top h1 { font-size:64px; line-height:1.08; margin:0 0 42px; max-width:none; text-wrap:balance; }
    #top .pays { margin:0; font-size:16px; white-space:nowrap; }
  `;
  document.head.appendChild(css);
  window.scrollTo(0, 0);
}"""

with sync_playwright() as p:
    b   = p.chromium.launch(channel="chrome", args=["--no-sandbox"])
    pg  = b.new_context(viewport={"width": SIZE[0], "height": SIZE[1]},
                        device_scale_factor=SCALE).new_page()
    pg.goto(URL, wait_until="networkidle", timeout=60_000)
    pg.wait_for_timeout(2_000)               # let the hero's entrance animation settle
    pg.evaluate(SUMMARISE)
    pg.wait_for_timeout(600)                 # and the relayout after it
    pg.locator("#top").screenshot(path=RAW)
    b.close()

card = Image.open(RAW).resize(SIZE, Image.LANCZOS)
card.save(OUT / "chulo-featured.png", optimize=True)
card.save(OUT / "chulo-featured.jpg", quality=86, optimize=True, progressive=True)
RAW.unlink()
print("wrote", OUT / "chulo-featured.jpg")

# If the landing page's markup changes, the selectors above are what breaks:
# nav, #top, .lead, .ctas, .pays, and the #logo sprite in the inline SVG.
