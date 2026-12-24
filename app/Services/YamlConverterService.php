<?php

namespace App\Services;

use Symfony\Component\Yaml\Yaml;
use App\Support\JsonNumbers;
use Symfony\Component\Yaml\Exception\ParseException;

class YamlConverterService
{
    public function yamlToJson(string $yaml): array
    {
        try {
            $data = $this->datesToStrings(Yaml::parse($yaml, Yaml::PARSE_OBJECT_FOR_MAP | Yaml::PARSE_DATETIME));
            return [
                'success' => true,
                'result' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR),
            ];
        } catch (ParseException $e) {
            return [
                'success' => false,
                'error' => 'Invalid YAML: ' . $e->getMessage(),
            ];
        } catch (\JsonException) {
            return [
                'success' => false,
                'error' => 'This YAML contains a value that JSON cannot represent, such as .inf, .nan or binary data.',
            ];
        }
    }

    public function jsonToYaml(string $json, int $indent = 2): array
    {
        json_decode($json);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Invalid JSON: ' . json_last_error_msg(),
            ];
        }

        try {
            $numbers = new JsonNumbers();
            $yaml = Yaml::dump(
                // Some YAML parsers read 1e3 as text, so exponents are written out
                json_decode($numbers->protect($json, exponents: false)),
                10,
                $indent,
                Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK | Yaml::DUMP_OBJECT_AS_MAP | Yaml::DUMP_EMPTY_ARRAY_AS_SEQUENCE
            );
            $yaml = $numbers->restore($yaml);
            return [
                'success' => true,
                'result' => $yaml,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Conversion error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * JSON has no date type, so dates become ISO 8601 strings.
     */
    private function datesToStrings(mixed $data): mixed
    {
        if ($data instanceof \DateTimeInterface) {
            // A date without a time is parsed as midnight UTC
            if ($data->format('H:i:s.u P') === '00:00:00.000000 +00:00') {
                return $data->format('Y-m-d');
            }

            return $data->format((int) $data->format('u') === 0 ? 'Y-m-d\TH:i:sp' : 'Y-m-d\TH:i:s.vp');
        }

        if (is_array($data) || $data instanceof \stdClass) {
            foreach ($data as $key => $value) {
                if (is_array($data)) {
                    $data[$key] = $this->datesToStrings($value);
                } else {
                    $data->{$key} = $this->datesToStrings($value);
                }
            }
        }

        return $data;
    }
}
