#!/usr/bin/env bash
# smoke.sh – requests every page from PHP's built-in server
#
# Usage:
#   SMOKE_PORT=8099 bash tests/smoke.sh
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
port="${SMOKE_PORT:-8099}"
base="http://127.0.0.1:$port"
work="$(mktemp -d)"
failed=0

php -d display_errors=0 -d log_errors=1 -d error_reporting=-1 \
  -S "127.0.0.1:$port" -t public router.php >"$work/log" 2>&1 &
server=$!
trap 'kill "$server" 2>/dev/null || true; rm -rf "$work"' EXIT

# Only this server's own log proves the bind; on a taken port a foreign server would answer.
for _ in $(seq 50); do
  grep -q ' started$' "$work/log" && break
  sleep 0.1
done
grep -q ' started$' "$work/log" || { cat "$work/log" >&2; exit 1; }

# check PATH ACCEPT_LANGUAGE STATUS [REGEX...]: the response, headers included, matches every regex.
check() {
  local path="$1" lang="$2" want="$3" got regex ok=1
  shift 3
  got="$(curl -s -i -o "$work/response" -w '%{http_code}' ${lang:+-H "Accept-Language: $lang"} "$base$path")" || true
  [[ "$got" == "$want" ]] || ok=0
  for regex in "$@"; do
    grep -qiE "$regex" "$work/response" || ok=0
  done
  [[ "$ok" == 1 ]] || { echo "FAIL: $path [$lang] => want $want $*, got $got"; failed=1; }
}

de='<html lang="de"' en='<html lang="en"' vary='^vary:.*accept-language' noindex='<meta name="robots" content="noindex">'
check / '' 200 "$de" "$vary"
check / 'en' 200 "$en"
check / 'en;q=0.9, de-AT;q=0.1' 200 "$de"
check / 'de;q=0, en' 200 "$en"
check / '*' 200 "$de"
check /cv '' 200 "$de" "$vary"
check /cv/ 'en' 200 "$en"
check /articles '' 404 "$de" "$noindex"
check /cv.php 'en' 404 "$en" "$noindex"

check /sitemap.xml '' 200
locs="$(sed -n 's|.*<loc>https://nicograef\.com\(.*\)</loc>.*|\1|p' "$work/response")"
[[ -n "$locs" ]] || { echo 'FAIL: /sitemap.xml lists no page'; failed=1; }
for path in $locs; do check "$path" '' 200 '<link rel="canonical"'; done

if grep -E 'PHP (Warning|Deprecated|Notice|Fatal)' "$work/log"; then failed=1; fi
[[ "$failed" == 1 ]] || echo 'smoke: ok'
exit "$failed"
