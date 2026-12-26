#!/usr/bin/env bash
# Read-only verification after the stable tag has been indexed on Packagist.
set -euo pipefail
root=$PWD
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
export COMPOSER_HOME="$tmp/home" COMPOSER_CACHE_DIR="$tmp/cache" COMPOSER_NO_INTERACTION=1
mkdir "$tmp/consumer"
cd "$tmp/consumer"
echo '{"name":"example/shop","require":{"dasta-gmbh/support-export-masker":"0.1.0"}}' >composer.json
composer update --no-dev --no-install --no-plugins --no-scripts --no-progress
python3 -I "$root/scripts/check_lock.py" "$GITHUB_SHA"
composer install --no-dev --prefer-dist --no-plugins --no-scripts --no-progress
pkg=vendor/dasta-gmbh/support-export-masker
for file in composer.json src/Masker.php bin/mask.php examples/support.csv examples/reordered.csv tests/run.php; do
  cmp "$root/$file" "$pkg/$file"
done
test "$(find "$pkg/src" -type f | wc -l)" = 1
php "$pkg/tests/run.php"
php -r 'require "vendor/autoload.php"; echo Dasta\SupportExportMasker\Masker::maskCsv(file_get_contents($argv[1]));' "$pkg/examples/support.csv" >api.csv
vendor/bin/mask.php "$pkg/examples/support.csv" >cli.csv
printf 'email,ticket_id,order_id\n[E-MAIL],[TICKET],1042\n' >expected.csv
cmp expected.csv api.csv
cmp expected.csv cli.csv
vendor/bin/mask.php "$pkg/examples/reordered.csv" >reordered.csv
printf 'order_id,email,ticket_id\n001042,[E-MAIL],[TICKET]\n' >expected-reordered.csv
cmp expected-reordered.csv reordered.csv
echo 'PASS Packagist 0.1.0, installed code, API and CLI'
