#!/bin/sh
# Downloads product photos from the current live site into assets/img/
# (file names match includes/data/products.php). Skips files that already exist,
# and retries each file a few times because the live server fails intermittently.
#   sh scripts/download-product-images.sh
cd "$(dirname "$0")/../assets/img" || exit 1
while read -r src dst; do
  [ -f "$dst" ] && continue
  if curl -sfL --retry 6 --retry-delay 3 --retry-all-errors "https://www.florafaunabaku.com/uploads/form-attachments/$src" -o "$dst.tmp"; then
    mv "$dst.tmp" "$dst"
    command -v sips >/dev/null && sips -Z 600 "$dst" --out "$dst" >/dev/null
    echo "ok    $dst"
  else
    rm -f "$dst.tmp"; echo "fail  $dst"
  fi
done <<'LIST'
nitro-potash-1.jpg nitropotash.jpg
ekip-tecno.jpg ekiptechno.jpg
1.jpg squadron-iron-6.jpg
2.jpg amino-turquaz-60.jpg
3.jpg ekip-bor-10.jpg
4.jpg calcium-pro-16.jpg
5.jpg roket-liquid-5.jpg
6.jpg sprindo.jpg
7.jpg winner-20-20-20.jpg
8.jpg winner-10-52-10.jpg
9.jpg merkur-mix.jpg
diamond.jpg diamond-humic.jpg
kansas.jpg kansas.jpg
marco.jpg marco.jpg
LIST
