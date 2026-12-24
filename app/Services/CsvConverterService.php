<?php

namespace App\Services;

class CsvConverterService
{
    public function parse(string $csv, string $delimiter = ','): array
    {
        // Excel starts UTF-8 files with a byte order mark, which would
        // otherwise become part of the first column name
        if (str_starts_with($csv, "\u{FEFF}")) {
            $csv = substr($csv, 3);
        }

        // Let fgetcsv find the record boundaries: splitting into lines first
        // breaks quoted fields that contain the delimiter or a newline.
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $csv);
        rewind($stream);

        $result = [];

        while (($row = fgetcsv($stream, null, $delimiter, '"', '')) !== false) {
            if (trim(implode('', $row)) !== '' || count($row) > 1) {
                $result[] = $row;
            }
        }

        fclose($stream);

        return $result;
    }

    public function toJson(string $csv, string $delimiter = ',', bool $hasHeaders = true): string
    {
        $rows = $this->parse($csv, $delimiter);

        if (empty($rows)) {
            return '[]';
        }

        if ($hasHeaders && count($rows) > 1) {
            $data = $this->toRecords($rows);

            return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        return json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function toSql(string $csv, string $tableName, string $delimiter = ',', bool $hasHeaders = true): string
    {
        $rows = $this->parse($csv, $delimiter);

        if (empty($rows)) {
            return '';
        }

        $table = $this->quoteIdentifier($tableName);
        $columns = '';

        if ($hasHeaders && count($rows) > 1) {
            $names = $this->columnNames(array_shift($rows), max(array_map('count', $rows)));
            $columns = ' (' . implode(', ', array_map($this->quoteIdentifier(...), $names)) . ')';
            // Every row needs one value per column
            $rows = array_map(fn ($row) => array_pad($row, count($names), null), $rows);
        }

        $statements = [];

        foreach ($rows as $row) {
            $values = implode(', ', array_map(
                fn ($v) => $v === null || $v === '' ? 'NULL' : "'" . addslashes($v) . "'",
                $row
            ));
            $statements[] = "INSERT INTO {$table}{$columns} VALUES ({$values});";
        }

        return implode("\n", $statements);
    }

    public function toPhpArray(string $csv, string $delimiter = ',', bool $hasHeaders = true): string
    {
        $rows = $this->parse($csv, $delimiter);

        if (empty($rows)) {
            return '[]';
        }

        if ($hasHeaders && count($rows) > 1) {
            $data = $this->toRecords($rows);

            return $this->formatPhpArray($data);
        }

        return $this->formatPhpArray($rows);
    }

    /**
     * @return list<array<string, ?string>>
     */
    private function toRecords(array $rows): array
    {
        $names = $this->columnNames(array_shift($rows), max(array_map('count', $rows)));

        return array_map(
            fn ($row) => array_combine($names, array_pad($row, count($names), null)),
            $rows
        );
    }

    /**
     * Give every column its own name, so that no value is lost: repeated names
     * become name_2, and columns without a name become column_3.
     */
    private function columnNames(array $headers, int $width): array
    {
        $headers = array_map(fn ($header) => trim((string) $header), array_pad($headers, $width, ''));
        $names = [];

        foreach ($headers as $index => $header) {
            $base = $header === '' ? 'column_' . ($index + 1) : $header;
            $name = $base;

            // Skip names that another column already has in the file
            for ($n = 2; in_array($name, $names, true) || ($name !== $header && in_array($name, $headers, true)); $n++) {
                $name = $base . '_' . $n;
            }

            $names[] = $name;
        }

        return $names;
    }

    private function quoteIdentifier(string $name): string
    {
        return '`' . str_replace('`', '``', $name) . '`';
    }

    private function quotePhpString(string $value): string
    {
        // Only these two characters are special in a single-quoted string
        return "'" . addcslashes($value, "'\\") . "'";
    }

    /**
     * Whether a value can be written as a PHP number without changing it. This
     * leaves out 007 (octal in PHP), +351, 1e5 and numbers too long to be exact.
     */
    private function isPlainNumber(string $value): bool
    {
        return (string) (int) $value === $value
            || (preg_match('/^-?(?:0|[1-9]\d*)\.\d+$/', $value) && strlen(ltrim($value, '-')) <= 16);
    }

    private function formatPhpArray(array $array, int $indent = 0): string
    {
        $spaces = str_repeat('    ', $indent);
        $innerSpaces = str_repeat('    ', $indent + 1);

        $isAssoc = array_keys($array) !== range(0, count($array) - 1);

        $items = [];
        foreach ($array as $key => $value) {
            $keyStr = $isAssoc ? $this->quotePhpString((string) $key) . ' => ' : '';

            if (is_array($value)) {
                $items[] = $innerSpaces . $keyStr . $this->formatPhpArray($value, $indent + 1);
            } elseif ($value === null) {
                $items[] = $innerSpaces . $keyStr . 'null';
            } elseif (is_bool($value)) {
                $items[] = $innerSpaces . $keyStr . ($value ? 'true' : 'false');
            } elseif ($this->isPlainNumber((string) $value)) {
                $items[] = $innerSpaces . $keyStr . $value;
            } else {
                $items[] = $innerSpaces . $keyStr . $this->quotePhpString($value);
            }
        }

        return "[\n" . implode(",\n", $items) . ",\n" . $spaces . "]";
    }
}
