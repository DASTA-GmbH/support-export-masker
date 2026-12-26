#!/usr/bin/env php
<?php
declare(strict_types=1);

use Dasta\SupportExportMasker\Masker;

require_once __DIR__ . '/../src/Masker.php';
ini_set('display_errors', '0');
if ($argc !== 2) {
    fwrite(STDERR, "Usage: php bin/mask.php path/to/export.csv\n");
    exit(2);
}
$path = $argv[1];
if ($path === '' || str_contains($path, '://') || !@is_file($path)) {
    fwrite(STDERR, "Expected a local CSV file.\n");
    exit(2);
}
$csv = @file_get_contents($path, false, null, 0, Masker::MAX_BYTES + 1);
if ($csv === false) {
    fwrite(STDERR, "Could not read the file.\n");
    exit(2);
}
try {
    $result = Masker::maskCsv($csv);
} catch (InvalidArgumentException $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(2);
}
if (@fwrite(STDOUT, $result) !== strlen($result)) {
    fwrite(STDERR, "Could not write complete output.\n");
    exit(3);
}
