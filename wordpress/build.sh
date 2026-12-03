#!/usr/bin/env bash
# Builds the theme's CSS and scripts. Needs Node.js. Run from anywhere:  bash wordpress/build.sh
set -euo pipefail
here="$(cd "$(dirname "$0")" && pwd)"
theme="$here/eea-theme"
npx --yes @tailwindcss/cli@4 -i "$theme/src/app.css" -o "$theme/assets/app.css" --minify
npx --yes esbuild@0.25 "$theme/src/podium.js" --bundle --minify --format=iife --target=es2020 --outfile="$theme/assets/podium.js"
npx --yes esbuild@0.25 "$theme/src/site.js" --minify --target=es2020 --outfile="$theme/assets/site.js"
echo "Built theme assets."
