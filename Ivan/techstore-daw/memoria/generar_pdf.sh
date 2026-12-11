#!/bin/bash
# Genera memoria.pdf a partir de memoria.html usando Brave en modo headless.
cd "$(dirname "$0")"
"/Applications/Brave Browser.app/Contents/MacOS/Brave Browser" \
  --headless --disable-gpu --no-pdf-header-footer --allow-file-access-from-files \
  --print-to-pdf="$PWD/memoria.pdf" "file://$PWD/memoria.html" 2>/dev/null
echo "Generado: $PWD/memoria.pdf"
