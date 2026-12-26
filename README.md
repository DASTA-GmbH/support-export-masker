# Support Export Masker

[German exercise](https://www.dasta-gmbh.de/wissen/datenschutz-check/#support-export-masker) · [English exercise](https://www.dasta-gmbh.de/en/insights/text-privacy-check/#support-export-masker)

A ticket and an order both have the number 1042. Which one should stay in a report? This small PHP library replaces the email and ticket columns with fixed labels. It keeps the order reference to reconcile the report with a shop export. All processing is local.

## Try the included sample

Use PHP 8.2 or newer in the 8.x series. From an extracted release, run

```sh
php bin/mask.php examples/support.csv
php bin/mask.php examples/reordered.csv
```

The first command prints

```csv
email,ticket_id,order_id
[E-MAIL],[TICKET],1042
```

The second command keeps 001042 in the first column. In spreadsheets, import the order column as text to preserve leading zeroes.

## Use in a PHP application

Once the package is listed on Packagist, install it with `composer require dasta-gmbh/support-export-masker:0.1.0`. There are no additional runtime dependencies.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use Dasta\SupportExportMasker\Masker;

$csv = "email,ticket_id,order_id\nalex@example.org,1042,1042\n";
try {
    echo Masker::maskCsv($csv);
} catch (InvalidArgumentException $e) {
    // Keep the entire export back for review. Avoid logging sensitive inputs.
    exit(2);
}
```

## Input contract

- Exactly three case-sensitive headers in any order. The names are `email`, `ticket_id` and `order_id`. Output preserves their order.
- Use comma-separated UTF-8 with optional initial BOM and LF or CRLF line breaks. Double quotes inside a quoted field must be doubled. Each record occupies one line. Blank lines, embedded line breaks, tabs and other ASCII control characters are rejected.
- Supply 1 to 10,000 data records and at most 2 MiB of input. Each order reference must contain 1 to 32 ASCII digits.
- Email and ticket values, including blanks, always become [E-MAIL] and [TICKET]. Their formats are not validated. Output uses LF without a BOM.
- Invalid input including unknown, repeated or missing columns raises InvalidArgumentException before any result is returned. The CLI writes to standard output only after validation. It exits with 0 for success, 2 for input errors and 3 for a detected write failure. Never redirect output to the input file.

## Before sharing

Check that headers correctly describe their columns. A phone number in order_id could pass the numeric check. An order reference may still identify a person. Decide whether the recipient needs it and can lawfully receive it. This tool cannot anonymize records or inspect free text elsewhere. Keep real exports out of repositories, issue reports and CI logs.
