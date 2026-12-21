"""
Velora CRM artwork: banners, panels, illustrations and UI icons, drawn from the brand palette.
Run:  python assets/img/velora/build_art.py   (writes the .svg files next to this script)
"""
import os

HERE = os.path.dirname(os.path.abspath(__file__))

BLUE, BLUE_DARK, LAGOON, LAGOON_DEEP = "#2453D6", "#1A3EA8", "#12A6BF", "#0E8FA6"
INK, CORAL, MIST, WHITE = "#0F1E3D", "#FF7A45", "#EAF0FF", "#FFFFFF"


def svg(w, h, body, defs=""):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" width="{w}" height="{h}" viewBox="0 0 {w} {h}">'
            f'<defs>{defs}</defs>{body}</svg>\n')


def lin(id_, stops, x2=1, y2=1):
    s = "".join(f'<stop offset="{o}" stop-color="{c}"/>' for o, c in stops)
    return f'<linearGradient id="{id_}" x1="0" y1="0" x2="{x2}" y2="{y2}">{s}</linearGradient>'


DOTS = ('<pattern id="dots" width="28" height="28" patternUnits="userSpaceOnUse">'
        '<circle cx="2" cy="2" r="2" fill="#fff" fill-opacity="0.16"/></pattern>')
SHADOW = ('<filter id="sh" x="-20%" y="-20%" width="140%" height="160%">'
          '<feDropShadow dx="0" dy="14" stdDeviation="16" flood-color="#0F1E3D" flood-opacity="0.28"/></filter>')


def card(x, y, w, h, inner, r=20):
    return (f'<g transform="translate({x} {y})"><rect width="{w}" height="{h}" rx="{r}" fill="#fff" filter="url(#sh)"/>'
            f'{inner}</g>')


def line(x, y, w, c="#D6E1FB", h=10):
    return f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{h / 2}" fill="{c}"/>'


# ---------------------------------------------------------------- login illustration (login pages)
# Content stays in the top ~75%: the login pages overlay a caption on the bottom of this image.
def login_art():
    w, h = 673, 760
    kanban = ""
    for i, (col, n) in enumerate(((BLUE, 3), (LAGOON, 2), (CORAL, 2))):
        cx = 24 + i * 140
        kanban += f'<rect x="{cx}" y="70" width="124" height="14" rx="7" fill="{col}"/>'
        for j in range(n):
            cy = 98 + j * 62
            kanban += (f'<rect x="{cx}" y="{cy}" width="124" height="52" rx="10" fill="{MIST}"/>'
                       + line(cx + 12, cy + 12, 80, "#BFD0F7", 8) + line(cx + 12, cy + 30, 54, "#D6E1FB", 8)
                       + f'<circle cx="{cx + 106}" cy="{cy + 34}" r="8" fill="{col}" fill-opacity="0.85"/>')
    board = card(105, 165, 452, 300,
                 f'<circle cx="28" cy="32" r="7" fill="{CORAL}"/><circle cx="50" cy="32" r="7" fill="{LAGOON}"/>'
                 f'<circle cx="72" cy="32" r="7" fill="{BLUE}"/>' + line(100, 27, 140, "#D6E1FB") + kanban, 24)
    bars = "".join(f'<rect x="{22 + i * 30}" y="{96 - v}" width="18" height="{v}" rx="6" fill="url(#bar)"/>'
                   for i, v in enumerate((30, 48, 38, 62, 74)))
    stats = card(60, 40, 200, 118, line(22, 22, 90, "#BFD0F7") + bars + line(22, 104, 0.1, "#fff", 1))
    contact = card(372, 486, 240, 96,
                   f'<circle cx="48" cy="48" r="26" fill="url(#g)"/>'
                   f'<circle cx="48" cy="41" r="9" fill="#fff"/><path d="M32 64 a16 13 0 0 1 32 0z" fill="#fff"/>'
                   + line(88, 32, 110, "#BFD0F7") + line(88, 54, 76)
                   + f'<circle cx="214" cy="28" r="9" fill="{CORAL}"/>')
    links = (f'<path d="M260 100 C 330 100, 330 165, 380 165" stroke="#fff" stroke-opacity="0.55" stroke-width="3" '
             f'stroke-dasharray="2 9" stroke-linecap="round" fill="none"/>'
             f'<path d="M430 465 C 430 478, 470 478, 480 486" stroke="#fff" stroke-opacity="0.55" stroke-width="3" '
             f'stroke-dasharray="2 9" stroke-linecap="round" fill="none"/>')
    body = (f'<rect width="{w}" height="{h}" fill="url(#bg)"/><rect width="{w}" height="{h}" fill="url(#dots)"/>'
            f'<circle cx="610" cy="90" r="230" fill="#fff" fill-opacity="0.07"/>'
            f'<circle cx="40" cy="700" r="200" fill="#fff" fill-opacity="0.06"/>'
            f'<circle cx="600" cy="110" r="10" fill="{CORAL}"/><circle cx="96" cy="520" r="6" fill="#fff" fill-opacity="0.7"/>'
            + links + board + stats + contact)
    defs = (lin("bg", (("0", BLUE_DARK), ("0.55", BLUE), ("1", LAGOON)))
            + lin("g", (("0", BLUE), ("1", LAGOON))) + lin("bar", (("0", LAGOON), ("1", BLUE)), 0, 1) + DOTS + SHADOW)
    return svg(w, h, body, defs)


# ---------------------------------------------------------------- wide header banner (help / setup pages)
def header_banner(w=1600, h=420):
    pts = [(0, 330), (180, 300), (340, 318), (520, 250), (700, 272), (880, 196), (1060, 220), (1240, 150), (1420, 168), (1600, 110)]
    path = "M" + " L".join(f"{x} {y}" for x, y in pts)
    nodes = "".join(f'<circle cx="{x}" cy="{y}" r="6" fill="#fff" fill-opacity="0.7"/>' for x, y in pts[1:-1])
    body = (f'<rect width="{w}" height="{h}" fill="url(#bg)"/><rect width="{w}" height="{h}" fill="url(#dots)"/>'
            f'<circle cx="1420" cy="-40" r="300" fill="#fff" fill-opacity="0.07"/>'
            f'<circle cx="120" cy="460" r="240" fill="#fff" fill-opacity="0.06"/>'
            f'<path d="{path} L{w} {h} L0 {h}Z" fill="#fff" fill-opacity="0.06"/>'
            f'<path d="{path}" stroke="#fff" stroke-opacity="0.45" stroke-width="4" fill="none" stroke-linejoin="round"/>'
            + nodes + f'<circle cx="1240" cy="150" r="11" fill="{CORAL}"/>')
    return svg(w, h, body, lin("bg", (("0", BLUE_DARK), ("0.5", BLUE), ("1", LAGOON)), 1, 0.35) + DOTS)


# ---------------------------------------------------------------- tall side panel (registration)
def register_panel():
    w, h = 583, 1080
    body = (f'<rect width="{w}" height="{h}" fill="url(#bg)"/><rect width="{w}" height="{h}" fill="url(#dots)"/>'
            f'<circle cx="140" cy="120" r="300" fill="#fff" fill-opacity="0.08"/>'
            f'<circle cx="30" cy="1080" r="200" fill="#fff" fill-opacity="0.07"/>'
            f'<circle cx="520" cy="620" r="120" fill="#fff" fill-opacity="0.05"/>'
            f'<circle cx="470" cy="300" r="10" fill="{CORAL}"/><circle cx="90" cy="760" r="7" fill="#fff" fill-opacity="0.6"/>')
    return svg(w, h, body, lin("bg", (("0", BLUE_DARK), ("0.6", BLUE), ("1", LAGOON)), 0.4, 1) + DOTS)


# ---------------------------------------------------------------- dark hero (demo signup page)
def hero_dark():
    w, h = 1920, 1080
    body = (f'<rect width="{w}" height="{h}" fill="url(#bg)"/><rect width="{w}" height="{h}" fill="url(#dots)"/>'
            f'<circle cx="1650" cy="160" r="420" fill="{LAGOON}" fill-opacity="0.16"/>'
            f'<circle cx="220" cy="980" r="360" fill="{BLUE}" fill-opacity="0.22"/>'
            f'<path d="M0 860 C 400 760, 700 900, 1050 720 S 1600 560, 1920 520" stroke="#fff" stroke-opacity="0.18" stroke-width="5" fill="none"/>'
            f'<circle cx="1050" cy="720" r="12" fill="{CORAL}"/>')
    return svg(w, h, body, lin("bg", (("0", INK), ("0.65", "#132A5E"), ("1", BLUE_DARK))) + DOTS)


# ---------------------------------------------------------------- article thumbnails (help / FAQ)
def thumb(kind):
    w, h = 800, 450
    art = {
        "growth": "".join(f'<rect x="{230 + i * 70}" y="{330 - v}" width="44" height="{v}" rx="12" fill="#fff" fill-opacity="{0.55 + i * 0.09}"/>'
                          for i, v in enumerate((70, 110, 150, 200, 250)))
                  + f'<path d="M210 250 L330 200 L420 220 L560 110" stroke="{CORAL}" stroke-width="10" fill="none" stroke-linecap="round" stroke-linejoin="round"/>'
                  + f'<path d="M530 104 L566 106 L562 142" stroke="{CORAL}" stroke-width="10" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        "social": f'<rect x="200" y="110" width="260" height="150" rx="30" fill="#fff"/><path d="M250 258 L238 300 L290 258Z" fill="#fff"/>'
                  + line(236, 150, 180, "#BFD0F7", 16) + line(236, 186, 120, "#D6E1FB", 16)
                  + f'<rect x="360" y="210" width="240" height="130" rx="30" fill="{INK}" fill-opacity="0.85"/><path d="M560 338 L576 372 L520 338Z" fill="{INK}" fill-opacity="0.85"/>'
                  + f'<path d="M480 262 c-12 -22 -46 -10 -36 16 c6 16 36 34 36 34 s30 -18 36 -34 c10 -26 -24 -38 -36 -16z" fill="{CORAL}"/>',
        "upsell": "".join(f'<ellipse cx="330" cy="{330 - i * 34}" rx="90" ry="26" fill="#fff" fill-opacity="{0.6 + i * 0.1}"/>' for i in range(4))
                  + "".join(f'<ellipse cx="490" cy="{330 - i * 34}" rx="70" ry="22" fill="#fff" fill-opacity="{0.55 + i * 0.1}"/>' for i in range(6))
                  + f'<path d="M600 300 L600 130 M560 170 L600 128 L640 170" stroke="{CORAL}" stroke-width="12" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
    }[kind]
    body = (f'<rect width="{w}" height="{h}" fill="url(#bg)"/><rect width="{w}" height="{h}" fill="url(#dots)"/>'
            f'<circle cx="700" cy="40" r="200" fill="#fff" fill-opacity="0.08"/>' + art)
    return svg(w, h, body, lin("bg", (("0", BLUE_DARK), ("1", LAGOON))) + DOTS)


# ---------------------------------------------------------------- UI icons
def icon_disc(inner, fill="url(#g)", size=100):
    return svg(size, size, f'<circle cx="50" cy="50" r="50" fill="{fill}"/>{inner}', lin("g", (("0", BLUE), ("1", LAGOON))))


STROKE = 'fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"'

ICONS = {
    # tasks badge (dashboards)
    "icon-tasks.svg": icon_disc(f'<rect x="30" y="26" width="34" height="46" rx="6" {STROKE}/>'
                                f'<path d="M38 40 l4 4 l8 -8 M38 56 l4 4 l8 -8" {STROKE}/>'
                                f'<path d="M62 70 l12 -12 l6 6 l-12 12 h-6z" fill="{CORAL}"/>'),
    # task summary rings (dashboards): progress arcs in four brand colours
    **{f"icon-ring-{n}.svg": svg(66, 66, f'<circle cx="33" cy="33" r="33" fill="{c}"/>'
                                 f'<circle cx="33" cy="33" r="16" fill="none" stroke="#fff" stroke-opacity="0.35" stroke-width="7"/>'
                                 f'<circle cx="33" cy="33" r="16" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" '
                                 f'stroke-dasharray="{d} 101" transform="rotate(-90 33 33)"/>')
       for n, c, d in (("blue", BLUE, 75), ("lagoon", LAGOON_DEEP, 55), ("coral", CORAL, 35), ("ink", INK, 88))},
    # outline icons on light cards
    "icon-leads.svg": svg(50, 50, f'<g fill="none" stroke="{LAGOON_DEEP}" stroke-width="3" stroke-linecap="round">'
                                  '<circle cx="25" cy="17" r="7"/><path d="M12 40 a13 12 0 0 1 26 0"/>'
                                  '<circle cx="11" cy="21" r="5"/><path d="M2 38 a9 9 0 0 1 9 -9"/>'
                                  '<circle cx="39" cy="21" r="5"/><path d="M48 38 a9 9 0 0 0 -9 -9"/></g>'),
    "icon-email-sent.svg": svg(120, 66, f'<g fill="none" stroke="{LAGOON_DEEP}" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">'
                                        '<rect x="4" y="4" width="84" height="58" rx="9"/><path d="M8 10 L46 40 L84 10"/>'
                                        f'<path d="M92 33 H114 M104 23 L114 33 L104 43" stroke="{CORAL}"/></g>'),
    # AI writing assistant (email templates)
    "icon-ai.svg": svg(50, 50, f'<path d="M22 6 L26 18 L38 22 L26 26 L22 38 L18 26 L6 22 L18 18Z" fill="{BLUE}"/>'
                               f'<path d="M38 30 L40 36 L46 38 L40 40 L38 46 L36 40 L30 38 L36 36Z" fill="{CORAL}"/>'
                               f'<circle cx="40" cy="10" r="3" fill="{LAGOON}"/>'),
    # placeholders
    "avatar-placeholder.svg": svg(100, 100, f'<circle cx="50" cy="50" r="50" fill="{MIST}"/>'
                                            f'<circle cx="50" cy="40" r="16" fill="#BFD0F7"/><path d="M22 80 a28 24 0 0 1 56 0z" fill="#BFD0F7"/>'),
    "default-avatar.svg": svg(512, 512, '<circle cx="256" cy="256" r="256" fill="url(#g)"/>'
                                        '<circle cx="256" cy="206" r="84" fill="#fff" fill-opacity="0.92"/>'
                                        '<path d="M110 420 a146 124 0 0 1 292 0z" fill="#fff" fill-opacity="0.92"/>',
                              lin("g", (("0", BLUE), ("1", LAGOON)))),
    # lead trend sparkline (dashboards)
    "wave.svg": svg(900, 600, f'<path d="M0 315 C 120 470, 200 330, 300 370 S 470 260, 560 330 S 760 200, 900 250" '
                              f'stroke="{LAGOON_DEEP}" stroke-width="14" fill="none" stroke-linecap="round"/>'
                              f'<circle cx="900" cy="250" r="0"/>'),
}

FILES = {
    "login-art.svg": login_art(),
    "header-banner.svg": header_banner(),
    "register-panel.svg": register_panel(),
    "hero-dark.svg": hero_dark(),
    "article-growth.svg": thumb("growth"),
    "article-social.svg": thumb("social"),
    "article-upsell.svg": thumb("upsell"),
    **ICONS,
}

if __name__ == "__main__":
    for name, content in FILES.items():
        with open(os.path.join(HERE, name), "w", encoding="utf8") as f:
            f.write(content)
    print(f"wrote {len(FILES)} files to {HERE}")
