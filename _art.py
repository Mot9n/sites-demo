# -*- coding: utf-8 -*-
"""Генерирует SVG-иллюстрации для демо-сайтов (сеть до фотостоков закрыта)."""
import os, random

BASE = r"C:\Users\motvi\sites"
random.seed(7)

def grain(w, h):
    dots = []
    for _ in range(int(w * h / 1600)):
        x, y = round(random.uniform(0, w), 1), round(random.uniform(0, h), 1)
        dots.append(f'<circle cx="{x}" cy="{y}" r="0.9" fill="#000" opacity="{random.uniform(.03,.09):.2f}"/>')
    return "".join(dots)

def frame(w, h, c1, c2, body, tint="#1a1512", accent="#ffffff", weave=.09):
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" width="{w}" height="{h}">
<defs>
  <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
    <stop offset="0" stop-color="{c1}"/><stop offset="1" stop-color="{c2}"/>
  </linearGradient>
  <filter id="soft" x="-20%" y="-20%" width="140%" height="140%">
    <feDropShadow dx="0" dy="14" stdDeviation="22" flood-color="{tint}" flood-opacity=".18"/>
  </filter>
  <pattern id="weave" width="8" height="8" patternUnits="userSpaceOnUse">
    <path d="M0 4h8M4 0v8" stroke="{accent}" stroke-opacity="{weave}" stroke-width="1"/>
  </pattern>
</defs>
<rect width="{w}" height="{h}" fill="url(#bg)"/>
<rect width="{w}" height="{h}" fill="url(#weave)"/>
{grain(w, h)}
{body}
</svg>'''

# ---------- одежда ----------
def tee(c):  # футболка
    return f'''<g filter="url(#soft)" fill="{c}" stroke="#140d09" stroke-width="3" stroke-linejoin="round">
<path d="M300 148c26 0 44 10 44 10l96 40-26 78-56-22v244c0 12-9 20-20 20H262c-11 0-20-8-20-20V254l-56 22-26-78 96-40s18-10 44-10z"/>
<path d="M262 158c10 22 26 32 38 32s28-10 38-32" fill="none" stroke="#140d09" stroke-width="4"/>
</g>'''

def shirt(c):  # рубашка
    return f'''<g filter="url(#soft)" fill="{c}" stroke="#140d09" stroke-width="3" stroke-linejoin="round">
<path d="M300 150l46 14 94 40-24 76-54-20v246c0 10-8 18-18 18h-88c-10 0-18-8-18-18V260l-54 20-24-76 94-40z"/>
<path d="M300 150l-24 44 24 22 24-22z" fill="#ffffff44"/>
<rect x="292" y="250" width="6" height="230" fill="#00000026"/>
<rect x="270" y="300" width="30" height="34" rx="3" fill="#00000012"/>
<rect x="300" y="300" width="30" height="34" rx="3" fill="#00000012"/>
</g>'''

def trousers(c):  # брюки
    return f'''<g filter="url(#soft)" fill="{c}" stroke="#140d09" stroke-width="3" stroke-linejoin="round">
<path d="M232 150h136l14 78-16 292c-1 14-8 20-22 20h-34c-12 0-18-8-20-20l-10-176-10 176c-2 12-8 20-20 20h-34c-14 0-21-6-22-20l-16-292z"/>
<path d="M232 150h136l4 26H228z" fill="#00000022"/>
<path d="M300 176v70" stroke="#00000055" stroke-width="4"/>
</g>'''

def coat(c):  # пальто
    return f'''<g filter="url(#soft)" fill="{c}" stroke="#140d09" stroke-width="3" stroke-linejoin="round">
<path d="M300 142l52 16 92 52-22 74-44-20v258c0 12-9 20-20 20h-116c-11 0-20-8-20-20V264l-44 20-22-74 92-52z"/>
<path d="M300 142l-34 52 34 26 34-26z" fill="#ffffff3d"/>
<path d="M300 224v318" stroke="#00000055" stroke-width="5"/>
<rect x="236" y="392" width="128" height="20" rx="4" fill="#00000033"/>
<circle cx="272" cy="300" r="7" fill="#ffffff88"/><circle cx="272" cy="340" r="7" fill="#ffffff88"/>
</g>'''

def cardigan(c):  # кардиган
    return f'''<g filter="url(#soft)" fill="{c}" stroke="#140d09" stroke-width="3" stroke-linejoin="round">
<path d="M300 148l52 14 86 44-20 70-40-18v250c0 12-9 20-20 20h-116c-11 0-20-8-20-20V258l-40 18-20-70 86-44z"/>
<path d="M300 148l-28 40 28 30 28-30z" fill="#ffffff3d"/>
<rect x="292" y="228" width="16" height="312" fill="#00000022"/>
<circle cx="300" cy="280" r="7" fill="#ffffff99"/><circle cx="300" cy="330" r="7" fill="#ffffff99"/><circle cx="300" cy="380" r="7" fill="#ffffff99"/>
</g>'''

def hanger():
    return '''<g stroke="#ffffff44" stroke-width="3" fill="none">
<path d="M300 96v-16a14 14 0 1 1 14 14"/><path d="M300 96l-84 44M300 96l84 44"/></g>'''

SHOP = [
    ("t-shirt.svg", "#f0e5d4", "#dccab0", tee("#2b211a")),
    ("shirt.svg",   "#ece0cc", "#d6c3a7", shirt("#33261d")),
    ("trousers.svg","#f2e8d8", "#ddccb2", trousers("#2e231b")),
    ("coat.svg",    "#e9dcc8", "#d2bea2", coat("#241a14")),
    ("cardigan.svg","#efe4d2", "#d8c6aa", cardigan("#31241b")),
]

# ---------- недвижимость ----------
def building(c):
    win = "".join(
        f'<rect x="{150 + col*72}" y="{150 + row*64}" width="44" height="40" fill="{c}" fill-opacity=".38" stroke="{c}" stroke-width="3"/>'
        for row in range(5) for col in range(4))
    return (f'<g>{win}'
            f'<rect x="128" y="128" width="312" height="352" fill="none" stroke="{c}" stroke-width="4"/>'
            f'<path d="M440 128v-40h80v40M520 88v70" stroke="{c}" stroke-width="4" fill="none"/>'
            f'<path d="M128 480h312" stroke="{c}" stroke-width="4"/></g>')

def house(c):
    return (f'<g stroke="{c}" stroke-width="5" fill="{c}" fill-opacity=".16" stroke-linejoin="round">'
            f'<path d="M150 470V300l150-105 150 105v170z"/><rect x="266" y="372" width="68" height="98" fill-opacity=".3"/>'
            f'<rect x="188" y="330" width="58" height="52" fill-opacity=".38"/><rect x="354" y="330" width="58" height="52" fill-opacity=".38"/>'
            f'</g><path d="M120 300L300 168l180 132" fill="none" stroke="{c}" stroke-width="6"/>')

def interior(c):
    return (f'<g fill="none" stroke="{c}" stroke-width="5">'
            f'<rect x="150" y="352" width="200" height="66" rx="12" fill="{c}" fill-opacity=".18"/>'
            f'<path d="M172 352v-34h156v34"/>'
            f'<rect x="380" y="230" width="86" height="188" fill="{c}" fill-opacity=".14"/>'
            f'<path d="M120 148h360M120 480h360" stroke-opacity=".45"/>'
            f'<circle cx="232" cy="292" r="24" fill="{c}" fill-opacity=".2"/><path d="M232 268v-40"/></g>')

def balcony(c):
    return (f'<g fill="none" stroke="{c}" stroke-width="5">'
            f'<rect x="140" y="150" width="320" height="300"/>'
            f'<rect x="176" y="190" width="112" height="120" fill="{c}" fill-opacity=".2"/>'
            f'<rect x="312" y="190" width="112" height="120" fill="{c}" fill-opacity=".2"/>'
            f'<path d="M160 380h280M160 380v54M440 380v54"/>'
            f'<path d="M200 380v54M240 380v54M280 380v54M320 380v54M360 380v54M400 380v54" stroke-width="4" stroke-opacity=".85"/>'
            f'<path d="M176 350c14-24 34-24 46 0zM376 350c14-24 34-24 46 0z" fill="{c}" fill-opacity=".3" stroke-width="3"/></g>')

def plan(c):
    return (f'<g fill="none" stroke="{c}" stroke-width="5">'
            f'<rect x="120" y="140" width="360" height="330"/>'
            f'<path d="M300 140v160M120 300h180M300 300h180M300 236h130"/>'
            f'<path d="M240 300a26 26 0 0 1 52 0" stroke-dasharray="7 7" stroke-width="4"/>'
            f'<rect x="150" y="180" width="86" height="34" fill="{c}" fill-opacity=".3"/>'
            f'<rect x="330" y="330" width="110" height="80" fill="{c}" fill-opacity=".18"/>'
            f'<circle cx="386" cy="370" r="14" stroke-width="4"/></g>')

ESTATE = [
    ("obj-1.svg", "#22432f", "#0e2119", building("#eccf9c")),
    ("obj-2.svg", "#223f2f", "#11241d", interior("#eccf9c")),
    ("obj-3.svg", "#1f3b2c", "#10241b", house("#eccf9c")),
    ("obj-4.svg", "#234233", "#11241c", balcony("#eccf9c")),
    ("obj-5.svg", "#1c3527", "#0c1f17", plan("#eccf9c")),
]

def hero_estate():
    body = building("#eccf9c") + '<g opacity=".35">' + interior("#eccf9c") + "</g>"
    return frame(1600, 900, "#1d3a2c", "#0c1f17", body)

def hero_shop():
    return frame(1200, 1500, "#d8c6ad", "#8a6b4f", hanger() + tee("#2b211a"))

def hero_garage():
    car = '''<g fill="none" stroke="#d9ff3c" stroke-width="3.5" opacity=".9">
<path d="M170 470l40-70c10-18 24-26 44-26h180c20 0 34 8 44 26l40 70"/>
<path d="M140 470h420v40H140z"/><circle cx="235" cy="512" r="26"/><circle cx="465" cy="512" r="26"/>
<path d="M250 400h210" stroke-opacity=".5"/></g>'''
    return frame(1400, 900, "#22261a", "#0d0f0a", car)

for name, c1, c2, body in SHOP:
    open(os.path.join(BASE, "tikho", "uploads", name), "w", encoding="utf-8").write(frame(600, 750, c1, c2, hanger() + body, weave=0))
for name, c1, c2, body in ESTATE:
    open(os.path.join(BASE, "kvadrat", "uploads", name), "w", encoding="utf-8").write(frame(800, 600, c1, c2, body, weave=0))

open(os.path.join(BASE, "tikho", "uploads", "hero.svg"), "w", encoding="utf-8").write(hero_shop())
open(os.path.join(BASE, "kvadrat", "uploads", "hero.svg"), "w", encoding="utf-8").write(hero_estate())
open(os.path.join(BASE, "garage47", "uploads", "hero.svg"), "w", encoding="utf-8").write(hero_garage())
print("готово", len(os.listdir(os.path.join(BASE, "tikho", "uploads"))))
