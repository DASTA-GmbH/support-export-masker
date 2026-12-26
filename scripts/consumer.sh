#!/usr/bin/env bash
# Resolve the prospective tag through Composer using only a temporary local repository.
set -euo pipefail
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
export COMPOSER_HOME="$tmp/home" COMPOSER_NO_INTERACTION=1
mkdir "$tmp/package" "$tmp/shop"
unzip -q out/Support-Export-Masker-0.1.0.zip -d "$tmp/package"
cd "$tmp/package"
composer validate --strict
composer test
git init -q -b main
git add .
git -c user.name=Test -c user.email=test@example.invalid commit -qm sample
git tag v0.1.0
sha=$(git rev-parse HEAD)
cd "$tmp/shop"
echo '{"name":"example/shop","repositories":[{"type":"vcs","url":"../package"},{"packagist.org":false}],"require":{"dasta-gmbh/support-export-masker":"0.1.0"}}' >composer.json
composer install --no-scripts --no-plugins --no-progress
test "$(php -r 'require "vendor/autoload.php"; echo Composer\InstalledVersions::getReference("dasta-gmbh/support-export-masker");')" = "$sha"
php -r 'require "vendor/autoload.php"; echo Dasta\SupportExportMasker\Masker::maskCsv(file_get_contents("../package/examples/support.csv"));' >actual
printf 'email,ticket_id,order_id\n[E-MAIL],[TICKET],1042\n' >expected
cmp expected actual
vendor/bin/mask.php ../package/examples/support.csv >actual
cmp expected actual
printf 'email,ticket_id,order_id\nsecret,1042,1042\nsecret,1043,invalid\n' >bad.csv
code=0
vendor/bin/mask.php bad.csv >actual 2>error || code=$?
test "$code" = 2 && test ! -s actual && test -s error && ! grep -q secret error || exit 1
echo 'PASS tag v0.1.0, installed PHP API, Composer binary, no partial output or input in error'
