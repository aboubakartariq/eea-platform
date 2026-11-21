# Renders the partnership social images in every language with Chrome.
#   public/og/partners-{lang}.png   1200x630  (link preview when the page is shared)
#   /tmp/social/partners-post-{lang}.png  1080x1080 (square post for Instagram/Facebook/LinkedIn)
import importlib.util, os, html
from playwright.sync_api import sync_playwright

spec = importlib.util.spec_from_file_location("p", os.path.join(os.path.dirname(__file__), "partners_i18n.py"))
m = importlib.util.module_from_spec(spec)
import contextlib, io
with contextlib.redirect_stdout(io.StringIO()):
    spec.loader.exec_module(m)
C = m.C

ROOT = "/home/claude/eea-platform"
NM = f"file://{ROOT}/node_modules"
SEAL = f"file://{ROOT}/public/brand/eea-seal.svg"
WORDS = [("EN","en","Olympiad"),("AR","ar","أولمبياد"),("MS","ms","Olimpiad"),("TR","tr","Olimpiyat"),("JA","ja","オリンピアード"),("NL","nl","Olympiade"),("FR","fr","Olympiade"),("RU","ru","Олимпиада")]
ACCENTS = ["#f7941d", "#0072bc", "#3d42a8", "#ec008c"]
CTA_LINE = {"en":"Enquire on our website","ar":"تواصل معنا عبر موقعنا","ms":"Hubungi kami di laman web kami","tr":"Web sitemizden bize ulaşın","ja":"詳しくはWebサイトへ","nl":"Neem contact op via onze website","fr":"Contactez-nous sur notre site","ru":"Подробнее на нашем сайте"}

FONTS = f"""
@font-face {{ font-family: Montserrat; font-weight: 800; src: url({NM}/@fontsource/montserrat/files/montserrat-latin-800-normal.woff2); }}
@font-face {{ font-family: Montserrat; font-weight: 800; src: url({NM}/@fontsource/montserrat/files/montserrat-cyrillic-800-normal.woff2); unicode-range: U+0400-045F, U+0490-0491; }}
@font-face {{ font-family: Inter; font-weight: 100 900; src: url({NM}/@fontsource-variable/inter/files/inter-latin-wght-normal.woff2); }}
@font-face {{ font-family: Inter; font-weight: 100 900; src: url({NM}/@fontsource-variable/inter/files/inter-cyrillic-wght-normal.woff2); unicode-range: U+0400-045F; }}
@font-face {{ font-family: Arabic; font-weight: 100 900; src: url({NM}/@fontsource-variable/noto-sans-arabic/files/noto-sans-arabic-arabic-wght-normal.woff2); }}
"""

def ring(size, word_px):
    import math
    items = []
    for i, (code, lang, w) in enumerate(WORDS):
        a = i / len(WORDS) * 2 * math.pi
        x = 50 + 42 * math.sin(a); y = 50 - 42 * math.cos(a)
        items.append(f'<div class="w" style="left:{x:.2f}%;top:{y:.2f}%"><b lang="{lang}" style="font-size:{word_px}px">{html.escape(w)}</b><i>{code}</i></div>')
    return f'''<div class="ring" style="width:{size}px;height:{size}px">
      <div class="o1"></div><div class="o2"></div>
      <div class="seal"><img src="{SEAL}"></div>
      {''.join(items)}</div>'''

def page(lang, c, w, h):
    p = c["p"]
    rtl = lang == "ar"
    title_font = "Arabic, Montserrat" if rtl else ("'Noto Sans CJK JP', 'Noto Sans CJK TC', sans-serif" if lang == "ja" else "Montserrat, Inter")
    body_font = "Arabic, Inter" if rtl else ("'Noto Sans CJK JP', 'Noto Sans CJK TC', sans-serif" if lang == "ja" else "Inter")
    chips = "".join(f'<span class="chip"><s style="background:{ACCENTS[i]}"></s>{html.escape(t[0])}</span>' for i, t in enumerate(p["types"]))
    square = w == h
    ring_size = 430 if not square else 440
    title_px = 64 if not square else 76
    if lang in ("ja",): title_px -= 8
    if lang in ("ru", "nl", "fr", "ms", "tr") and not square: title_px -= 6
    layout = f'''
      <div class="text">
        <div class="eyebrow">{html.escape(p["eyebrow"])}</div>
        <h1>{html.escape(p["title"])}</h1>
        <div class="chips">{chips}</div>
        <div class="cta"><span class="btn">{html.escape(p["cta"])}</span><span class="hint">{html.escape(CTA_LINE[lang])}</span></div>
      </div>
      <div class="art">{ring(ring_size, 20 if not square else 21)}</div>'''
    return f'''<!doctype html><html lang="{lang}" dir="{'rtl' if rtl else 'ltr'}"><head><meta charset="utf-8"><style>{FONTS}
    * {{ box-sizing: border-box; margin: 0; }}
    body {{ width:{w}px; height:{h}px; overflow:hidden; background:#14164a; color:#fff; font-family:{body_font}; position:relative; }}
    .glow {{ position:absolute; inset:0; background: radial-gradient(circle at {'20%' if rtl else '80%'} {'72%' if square else '50%'}, rgba(0,114,188,.45), transparent 55%), radial-gradient(circle at {'85%' if rtl else '10%'} 0%, rgba(247,148,29,.18), transparent 40%); }}
    .frame {{ position:absolute; inset:{'56px' if square else '48px 56px'}; display:{'flex' if not square else 'block'}; align-items:center; gap:24px; }}
    .text {{ flex: 1.05; position:relative; z-index:2; }}
    .eyebrow {{ color:#f7941d; font: 700 {'24px' if square else '20px'} {body_font}; letter-spacing:.02em; }}
    h1 {{ margin-top:16px; font-family:{title_font}; font-weight:800; font-size:{title_px}px; line-height:1.08; letter-spacing:{'0' if rtl or lang=='ja' else '-0.02em'}; text-wrap:balance; max-width:{'900px' if square else '640px'}; }}
    .chips {{ margin-top:{'30px' if square else '26px'}; display:flex; flex-wrap:wrap; gap:10px; max-width:{'640px' if square else '620px'}; }}
    .chip {{ display:inline-flex; align-items:center; gap:10px; padding:10px 16px; border-radius:999px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.16); font-size:{'21px' if square else '18px'}; font-weight:600; }}
    .chip s {{ width:12px; height:12px; border-radius:99px; text-decoration:none; display:inline-block; }}
    .cta {{ margin-top:{'34px' if square else '30px'}; display:flex; align-items:center; gap:18px; flex-wrap:wrap; }}
    .btn {{ background:#f7941d; color:#14164a; font-weight:800; padding:16px 28px; border-radius:999px; font-size:{'24px' if square else '21px'}; }}
    .hint {{ color:#b9bfe9; font-size:{'21px' if square else '18px'}; }}
    .art {{ flex:1; display:flex; justify-content:center; {'position:absolute; left:0; right:0; bottom:-6px;' if square else ''} }}
    .ring {{ position:relative; }}
    .o1 {{ position:absolute; inset:6%; border-radius:50%; border:1px solid rgba(255,255,255,.12); }}
    .o2 {{ position:absolute; inset:22%; border-radius:50%; border:1.5px dashed rgba(247,148,29,.45); }}
    .seal {{ position:absolute; inset:34%; border-radius:50%; background:#fff; display:grid; place-items:center; box-shadow:0 0 90px rgba(247,148,29,.4); }}
    .seal img {{ width:80%; }}
    .w {{ position:absolute; transform:translate(-50%,-50%); background:rgba(29,31,92,.92); border:1px solid rgba(255,255,255,.16); border-radius:16px; padding:8px 14px; text-align:center; direction:ltr; }}
    .w b {{ display:block; font-family: Montserrat, Arabic, 'Noto Sans CJK JP', 'Noto Sans CJK TC', sans-serif; font-weight:800; white-space:nowrap; }}
    .w b[lang=ar] {{ font-family: Arabic; }}
    .w i {{ display:block; font-style:normal; color:#f7941d; font-size:11px; font-weight:700; letter-spacing:.2em; margin-top:2px; }}
    .brand {{ position:absolute; {'left' if rtl else 'right'}: {'56px' if square else '56px'}; top:{'56px' if square else '40px'}; display:{'flex' if square else 'none'}; align-items:center; gap:12px; font: 800 22px Montserrat; }}
    .brand img {{ width:52px; height:52px; background:#fff; border-radius:50%; padding:3px; }}
    </style></head><body><div class="glow"></div>
    <div class="brand"><img src="{SEAL}">EEA</div>
    <div class="frame">{layout}</div></body></html>'''

os.makedirs(f"{ROOT}/public/og", exist_ok=True)
os.makedirs("/tmp/social", exist_ok=True)
with sync_playwright() as pw:
    b = pw.chromium.launch(executable_path="/usr/bin/google-chrome")
    for lang, c in C.items():
        for (w, h, out) in [(1200, 630, f"{ROOT}/public/og/partners-{lang}.png"), (1080, 1080, f"/tmp/social/partners-post-{lang}.png")]:
            pg = b.new_page(viewport={"width": w, "height": h})
            path = f"/tmp/social/card-{lang}-{w}.html"
            open(path, "w").write(page(lang, c, w, h))
            pg.goto("file://" + path); pg.wait_for_timeout(400)
            pg.screenshot(path=out)
            pg.close()
    b.close()
print("done")
