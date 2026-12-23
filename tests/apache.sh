#!/usr/bin/env bash
# apache.sh – checks public/.htaccess on a real Apache, set up like production: MultiViews on, behind a TLS proxy
#
# Usage:
#   make apache    # passes the pinned APACHE_IMAGE; needs Docker
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
conf='ServerName localhost
AddType application/x-httpd-php .php
<Directory /var/www/html>
  AllowOverride All
  Options Indexes FollowSymLinks MultiViews
</Directory>'
id="$(docker run -d --rm -p 127.0.0.1::80 -v "$PWD/public:/var/www/html:ro" -e CONF="$conf" "$APACHE_IMAGE" \
  sh -c 'echo "$CONF" >/etc/apache2/conf-enabled/site.conf; a2enmod -q rewrite headers; exec apache2-foreground')"
trap 'docker kill "$id" >/dev/null' EXIT
base="http://$(docker port "$id" 80)"
for _ in $(seq 50); do curl -s -o /dev/null "$base/" && break; sleep 0.1; done
failed=0

# check URL STATUS [REGEX...]: the response, headers included, matches every regex.
check() {
  local url="$1" want="$2" host path response regex ok=1
  shift 2
  host="${url#*://}" host="${host%%/*}" path="/${url#*://*/}"
  response="$(curl -s -i --path-as-is -H "Host: $host" -H "X-Forwarded-Proto: ${url%%:*}" "$base$path" | tr -d '\0\r')"
  [[ "$response" == "HTTP/1.1 $want "* ]] || ok=0
  for regex in "$@"; do
    grep -qiE "$regex" <<<"$response" || ok=0
  done
  [[ "$ok" == 1 ]] || { echo "FAIL: $url => want $want $*, got ${response%%$'\n'*}"; failed=1; }
}

site=https://nicograef.com
check $site/ 200 '^vary:.*accept-language' '^cache-control: no-cache' '^strict-transport-security:' \
  '^x-content-type-options: nosniff' '^referrer-policy:' "^content-security-policy: default-src 'none'"
check $site/cv 200
check $site/cv/ 200
check $site/sitemap.xml 200
check $site/assets/js/theme.js 200 '^cache-control: .*immutable'
check $site/assets/img/nico.webp 200 '^content-type: image/webp' '^cache-control: public, max-age=3600$'
check $site/assets/ 403
for path in articles index 404 cv/x cv.php cv.php/x cv%2ephp content content/cv.json lib/lang.php templates/home.php; do
  check "$site/$path" 404 'content="noindex"'
done
for origin in http://nicograef.com https://www.nicograef.com http://nicograef.de; do
  check "$origin/cv?a=b" 301 "^location: $site/cv\?a=b$"
done

[[ "$failed" == 1 ]] || echo 'apache: ok'
exit "$failed"
