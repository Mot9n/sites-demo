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
