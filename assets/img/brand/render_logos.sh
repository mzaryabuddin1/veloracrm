#!/usr/bin/env bash
# Regenerates the Velora CRM PNG logos from the SVG masters (Windows, Git Bash).
#   bash assets/img/brand/render_logos.sh
set -euo pipefail
cd "$(dirname "$0")"
python build_logos.py

BROWSER="/c/Program Files (x86)/Microsoft/Edge/Application/msedge.exe"
[ -x "$BROWSER" ] || BROWSER="/c/Program Files/Google/Chrome/Application/chrome.exe"
DIR="$(cygpath -m "$PWD")"

# render <source.svg> <out.png> <width> <height>
# Edge's launcher returns before the screenshot is written, so each job gets its own page
# and we wait for its output before starting the next one.
render() {
  local page="_render_${2%.png}.html"
  printf '<!DOCTYPE html><html><body style="margin:0;background:transparent"><img src="%s" style="display:block;width:%spx;height:%spx"></body></html>' "$1" "$3" "$4" > "$page"
  rm -f "$2"
  "$BROWSER" --headless --disable-gpu --hide-scrollbars --force-device-scale-factor=1 \
    --default-background-color=00000000 --virtual-time-budget=3000 --window-size="$3,$4" \
    --screenshot="$DIR/$2" "file:///$DIR/$page" >/dev/null 2>&1 || true
  for _ in $(seq 1 100); do [ -s "$2" ] && break; sleep 0.2; done
  sleep 0.5
  rm -f "$page"
  echo "rendered $2 ($3x$4)"
}

render logo.svg         logo.png         820 300
render logo-white.svg   logo-white.png   820 300
render logo-stacked.svg logo-stacked.png 574 550
render mark.svg         mark-512.png     512 512
render mark.svg         mark-192.png     192 192

# favicon.ico holding the 192px PNG (ICO may embed PNG data directly).
python -c "
import struct
imgs = [open(f, 'rb').read() for f in ('mark-192.png',)]
out = struct.pack('<HHH', 0, 1, len(imgs))
offset = 6 + 16 * len(imgs)
for data, s in zip(imgs, (192,)):
    out += struct.pack('<BBBBHHII', s, s, 0, 0, 1, 32, len(data), offset)
    offset += len(data)
open('favicon.ico', 'wb').write(out + b''.join(imgs))
print('wrote favicon.ico')
"

# Install into the places the app loads them from.
ROOT="../../.."
cp mark-192.png "$ROOT/assets/img/favicon.png"
cp mark-192.png "$ROOT/assets/dist/img/favicon.png"
cp favicon.ico  "$ROOT/assets/icon/favicon.ico"
cp favicon.ico  "$ROOT/favicon.ico"
echo "installed logos and favicons"
