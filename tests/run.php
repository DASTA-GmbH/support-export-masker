<?php
declare(strict_types=1);

use Dasta\SupportExportMasker\Masker;

require_once __DIR__ . '/../src/Masker.php';
$passed = 0;
function check(bool $ok, string $test): void
{
    global $passed;
    if (!$ok) {
        throw new RuntimeException("Failed: $test");
    }
    ++$passed;
}

$h = "email,ticket_id,order_id\n";
$row = "alex@example.org,1042,1042\n";
$masked = "[E-MAIL],[TICKET],1042\n";
$examples = __DIR__ . '/../examples/';
check(Masker::maskCsv(file_get_contents($examples . 'support.csv')) === $h . $masked, 'same number');
check(Masker::maskCsv(file_get_contents($examples . 'reordered.csv')) ===
    "order_id,email,ticket_id\n001042,[E-MAIL],[TICKET]\n", 'leading zeroes');
$values = ['email' => 'alex@example.org', 'ticket_id' => '1042', 'order_id' => '1042'];
$expected = ['email' => '[E-MAIL]', 'ticket_id' => '[TICKET]', 'order_id' => '1042'];
foreach (['012', '021', '102', '120', '201', '210'] as $permutation) {
    $keys = array_map(fn($i) => array_keys($values)[$i], str_split($permutation));
    $header = implode(',', $keys) . "\n";
    $line = fn($data) => implode(',', array_map(fn($k) => $data[$k], $keys)) . "\n";
    check(Masker::maskCsv($header . $line($values)) === $header . $line($expected), $permutation);
}
foreach ([
    "\xEF\xBB\xBF" . $h . $row,
    str_replace("\n", "\r\n", $h . $row),
    trim($h . $row),
    $h . '"ä,ß","""text""","1042"',
    $h . ',,1042',
    $h . '=1,+1,1042',
    '"email",ticket_id,"order_id"' . "\n" . $row,
    $h . $masked,
] as $i => $csv) {
    check(Masker::maskCsv($csv) === $h . $masked, "valid $i");
}
check(Masker::maskCsv($h . str_repeat($row, 10000)) === $h . str_repeat($masked, 10000), '10k rows');
$limit = $h . str_repeat('a', Masker::MAX_BYTES - strlen($h . $row)) . $row;
check(Masker::maskCsv($limit) === $h . $masked, 'exact size');
$long = str_repeat('9', 32);
check(Masker::maskCsv($h . ',,' . $long) === $h . '[E-MAIL],[TICKET],' . $long . "\n", '32 digits');
foreach ([
    '', $h, $row, "email,ticket_id\na,b", "email,email,order_id\na,b,2",
    "email,ticket_id,notes\na,b,2", "email,ticket_id,order_id,notes\na,b,2,c",
    strtoupper($h) . $row, ' ' . $h . $row, $h . $row . "\n", $h . 'a,b', $h . 'a,b,1,',
    $h . 'a,b,', $h . 'a,b,=123', $h . 'a,b, 12', $h . 'a,b,１２', $h . 'a,b,3.0',
    $h . 'a,b,' . $long . '9', $h . '"broken,b,1', $h . '"ok"x,b,1', $h . 'a,b",1',
    $h . "a,\xFF,1", $h . "a,\0,1", $h . "a\tb,b,1", $h . "a\rb,b,1",
    $h . "\"a\nb\",b,1", $h . $row . 'alex@example.org,x,y',
    $limit . "\n", $h . str_repeat($row, 10001),
] as $i => $csv) {
    try {
        Masker::maskCsv($csv);
        check(false, "accepted invalid $i");
    } catch (InvalidArgumentException $e) {
        check(!str_contains($e->getMessage(), 'alex@example.org'), "invalid $i");
    }
}
echo "PASS $passed checks on PHP " . PHP_VERSION . "\n";
