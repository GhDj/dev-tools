<?php

namespace App\Support;

/**
 * Carries the numbers of a JSON document through json_decode() unchanged.
 *
 * PHP turns integers above PHP_INT_MAX into floats and drops the zeros of 1.0,
 * so numbers are swapped for unique strings before decoding and put back in
 * the output.
 */
class JsonNumbers
{
    private string $marker;

    public function __construct()
    {
        $this->marker = 'num' . bin2hex(random_bytes(8)) . 'x';
    }

    /**
     * @param  string  $json  A valid JSON document
     * @param  bool  $exponents  Whether to also keep numbers such as 1e3 as written
     */
    public function protect(string $json, bool $exponents = true): string
    {
        $exponent = $exponents ? '(?:[eE][+-]?\d+)?+' : '(?![\d.eE])';

        return self::outsideStrings($json, fn (string $part) => preg_replace(
            '/(?<![\d.eE+-])-?\d++(?:\.\d++)?+' . $exponent . '/',
            '"' . $this->marker . '$0_"',
            $part
        ));
    }

    /**
     * Put the numbers back, with or without quotes around the placeholder.
     */
    public function restore(string $output): string
    {
        return preg_replace('/"?' . $this->marker . '([^_]+)_"?/', '$1', $output);
    }

    /**
     * Remove commas before ] or }, but not inside strings.
     */
    public static function stripTrailingCommas(string $json): string
    {
        return self::outsideStrings($json, fn (string $part) => preg_replace('/,(?=\s*[\]}])/', '', $part));
    }

    /**
     * Apply a change to the parts of a JSON text that are not inside strings.
     * This scans by hand because one regex for it fails on very long strings.
     */
    private static function outsideStrings(string $json, callable $change): string
    {
        $result = '';
        $position = 0;
        $length = strlen($json);

        while ($position < $length) {
            $outside = strcspn($json, '"', $position);
            $result .= $change(substr($json, $position, $outside));
            $position += $outside;

            if ($position >= $length) {
                break;
            }

            $end = $position + 1;
            while (($end += strcspn($json, '"\\', $end)) < $length && $json[$end] === '\\') {
                $end += 2;
            }

            $result .= substr($json, $position, $end + 1 - $position);
            $position = $end + 1;
        }

        return $result;
    }
}
