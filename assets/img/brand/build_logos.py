"""
Velora CRM logo sources.

Writes the SVG masters next to this file. PNGs are rendered from them with headless
Edge/Chrome (see render_logos.sh) so the wordmark font is baked in.
"""
import os

HERE = os.path.dirname(os.path.abspath(__file__))
BLUE = "#2453D6"    # Velora Blue (primary)
LAGOON = "#12A6BF"  # gradient end
INK = "#0F1E3D"     # wordmark / dark surfaces
CORAL = "#FF7A45"   # accent
FONT = "'Segoe UI', 'Poppins', Arial, sans-serif"


def defs():
    return f"""<defs>
    <linearGradient id="vg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{BLUE}"/>
      <stop offset="1" stop-color="{LAGOON}"/>
    </linearGradient>
  </defs>"""


def mark(x=0, y=0, size=256):
    """Rounded tile with a 'V' that doubles as a rising pipeline: a lighter first stage,
    a solid upward stroke and a node where the lead converts."""
    s = size / 256
    return f"""<g transform="translate({x} {y}) scale({s})">
    <rect x="8" y="8" width="240" height="240" rx="60" fill="url(#vg)"/>
    <path d="M62 86 L118 182" stroke="#fff" stroke-opacity="0.6" stroke-width="30" stroke-linecap="round" fill="none"/>
    <path d="M118 182 L182 74" stroke="#fff" stroke-width="30" stroke-linecap="round" fill="none"/>
    <circle cx="192" cy="58" r="21" fill="{CORAL}"/>
  </g>"""


def svg(w, h, body):
    return f"""<svg xmlns="http://www.w3.org/2000/svg" width="{w}" height="{h}" viewBox="0 0 {w} {h}">
  {defs()}
  {body}
</svg>
"""


def horizontal(text_color, sub_color):
    return svg(820, 300, f"""{mark(10, 22, 256)}
  <text x="310" y="196" font-family="{FONT}" font-weight="700" font-size="168" letter-spacing="-4" fill="{text_color}">Velora</text>
  <text x="318" y="268" font-family="{FONT}" font-weight="600" font-size="52" letter-spacing="22" fill="{sub_color}">CRM</text>""")


def stacked():
    return svg(574, 550, f"""{mark(167, 10, 240)}
  <text x="287" y="410" text-anchor="middle" font-family="{FONT}" font-weight="700" font-size="128" letter-spacing="-3" fill="{INK}">Velora</text>
  <text x="298" y="492" text-anchor="middle" font-family="{FONT}" font-weight="600" font-size="44" letter-spacing="20" fill="{BLUE}">CRM</text>""")


files = {
    "logo.svg": horizontal(INK, BLUE),
    "logo-white.svg": horizontal("#FFFFFF", "#BFD0FF"),
    "logo-stacked.svg": stacked(),
    "mark.svg": svg(256, 256, mark()),
}
for name, content in files.items():
    with open(os.path.join(HERE, name), "w", encoding="utf8") as f:
        f.write(content)
    print("wrote", name)
