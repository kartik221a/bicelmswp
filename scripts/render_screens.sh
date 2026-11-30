#!/bin/bash
# Render all BICE design screens to full-page screenshots at device viewports.
set -u
DIR=/home/z/my-project/download/bice-designs
OUT=$DIR/screenshots
mkdir -p "$OUT"

# file|width|height
LIST=(
"01-homepage-desktop.html|1440|900"
"02-catalog-desktop.html|1440|900"
"03-course-landing-desktop.html|1440|900"
"04-login.html|1440|900"
"05-register.html|1440|900"
"06-student-dashboard.html|1440|900"
"07-learning-interface.html|1440|820"
"08-admin-dashboard.html|1440|900"
"09-checkout-desktop.html|1440|900"
"10-payment-success.html|1440|900"
"11-homepage-mobile.html|375|812"
"12-dashboard-mobile.html|375|812"
"13-learning-mobile.html|375|812"
"14-course-landing-tablet.html|768|1024"
"15-learning-tablet.html|768|1024"
)

for item in "${LIST[@]}"; do
  IFS='|' read -r f w h <<< "$item"
  name="${f%.html}"
  echo "== $name ($w x $h)"
  agent-browser set viewport "$w" "$h" >/dev/null 2>&1
  agent-browser open "file://$DIR/screens/$f" >/dev/null 2>&1
  agent-browser wait --load networkidle --timeout 20000 >/dev/null 2>&1
  agent-browser wait 800 >/dev/null 2>&1
  agent-browser screenshot --full "$OUT/$name.png" 2>&1 | tail -1
done
agent-browser close >/dev/null 2>&1
echo "DONE"
ls -la "$OUT"
