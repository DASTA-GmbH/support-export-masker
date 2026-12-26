<?php
declare(strict_types=1);

namespace Dasta\SupportExportMasker;

use InvalidArgumentException;

/** Strict, local three-column CSV transformation. Never infer a field from its value. */
final class Masker
{
    public const MAX_BYTES = 2_097_152;
    public const MAX_ROWS = 10_000;

    /**
     * @throws InvalidArgumentException on any invalid record, without returning partial results
     */
    public static function maskCsv(string $csv): string
    {
        if (strlen($csv) > self::MAX_BYTES || preg_match('//u', $csv) !== 1) {
            throw new InvalidArgumentException('Expected UTF-8 input of at most 2 MiB.');
        }
        if (str_starts_with($csv, "\xEF\xBB\xBF")) {
            $csv = substr($csv, 3);
        }
        $csv = str_replace("\r\n", "\n", $csv);
        if (preg_match('/[\x00-\x09\x0B-\x1F\x7F]/', $csv) !== 0) {
            throw new InvalidArgumentException('Unsupported control character.');
        }
        if (str_ends_with($csv, "\n")) {
            $csv = substr($csv, 0, -1);
        }
        $count = substr_count($csv, "\n");
        if ($count < 1 || $count > self::MAX_ROWS) {
            throw new InvalidArgumentException('Expected a header and 1 to 10000 data records.');
        }
        $lines = explode("\n", $csv);
        $header = self::fields($lines[0], 1);
        $sorted = $header;
        sort($sorted, SORT_STRING);
        if ($sorted !== ['email', 'order_id', 'ticket_id']) {
            throw new InvalidArgumentException('Use email, ticket_id and order_id exactly once each.');
        }
        $positions = array_flip($header);
        $output = implode(',', $header) . "\n";
        for ($i = 1; $i <= $count; ++$i) {
            $fields = self::fields($lines[$i], $i + 1);
            $order = $fields[$positions['order_id']];
            if (preg_match('/\A[0-9]{1,32}\z/', $order) !== 1) {
                throw new InvalidArgumentException('Invalid order_id on line ' . ($i + 1) . '.');
            }
            $fields[$positions['email']] = '[E-MAIL]';
            $fields[$positions['ticket_id']] = '[TICKET]';
            $output .= implode(',', $fields) . "\n";
        }
        return $output;
    }

    /** Parse one record. Reject stray quotes, unclosed fields and ambiguous separators. */
    private static function fields(string $line, int $number): array
    {
        $fields = [];
        $pos = 0;
        $length = strlen($line);
        $error = 'Invalid three-column CSV on line ' . $number . '.';
        for ($n = 0; $n < 3; ++$n) {
            if (($line[$pos] ?? '') === '"') {
                $start = ++$pos;
                while (true) {
                    $end = strpos($line, '"', $pos);
                    if ($end === false) {
                        throw new InvalidArgumentException($error);
                    }
                    $pos = $end + 1;
                    if (($line[$pos] ?? '') !== '"') {
                        break;
                    }
                    ++$pos;
                }
                $fields[] = str_replace('""', '"', substr($line, $start, $end - $start));
            } else {
                $size = strcspn($line, ',"', $pos);
                $fields[] = substr($line, $pos, $size);
                $pos += $size;
            }
            if ($n < 2) {
                if (($line[$pos] ?? '') !== ',') {
                    throw new InvalidArgumentException($error);
                }
                ++$pos;
            } elseif ($pos !== $length) {
                throw new InvalidArgumentException($error);
            }
        }
        return $fields;
    }
}
