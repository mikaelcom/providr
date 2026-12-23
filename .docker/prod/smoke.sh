#!/usr/bin/env bash
# Essai de l'image de production avec une base MariaDB jetable : schéma créé puis migré deux fois,
# pages publiques, données non servies, tâches planifiées. Usage : smoke.sh <image>
set -euo pipefail
image="$1"
dir="$(cd "$(dirname "$0")" && pwd)"
net="providr-smoke-$$"
run=(docker run --rm --network "$net" --env-file "$dir/build.env")
cleanup() {
  docker rm -f "$net-db" "$net-web" >/dev/null 2>&1 || true
  docker network rm "$net" >/dev/null 2>&1 || true
}
trap cleanup EXIT

docker network create "$net" >/dev/null
docker run -d --name "$net-db" --network "$net" --network-alias mariadb \
  -e MARIADB_RANDOM_ROOT_PASSWORD=1 -e MARIADB_DATABASE=providr \
  -e MARIADB_USER=providr -e MARIADB_PASSWORD=providr mariadb:11.8 >/dev/null
for _ in $(seq 60); do
  docker exec "$net-db" healthcheck.sh --connect --innodb_initialized >/dev/null 2>&1 && break
  sleep 1
done

echo "==> Migration sur une base vide, puis à nouveau"
"${run[@]}" "$image" providr-migrate
"${run[@]}" "$image" providr-migrate

echo "==> Tâches planifiées"
for cmd in providr:generate:package providr:sami:generate providr:send:emails providr:wsdl:update providr:delete:data; do
  "${run[@]}" "$image" php bin/console "$cmd"
done

echo "==> Site"
docker run -d --name "$net-web" --network "$net" --env-file "$dir/build.env" -p 127.0.0.1::8080 "$image" >/dev/null
url="http://$(docker port "$net-web" 8080/tcp)"
for _ in $(seq 30); do curl -fs -o /dev/null "$url/healthz" && break; sleep 1; done
fail=0
check() {
  local got
  got="$(curl -s -o /dev/null -w '%{http_code}' "$url$1")"
  echo "$got $1"
  [ "$got" = "$2" ] || { echo "attendu : $2"; fail=1; }
}
check /healthz 204
check / 200
check /login 200
check /explore 200
check /sitemap.xml 200
check /build/manifest.json 200
check /admin/dashboard 302
check /wsdls/1/main.wsdl 403
check /uploads/test.php 403
check /nexiste-pas 404
[ "$fail" = 0 ] || docker logs "$net-web"
exit "$fail"
