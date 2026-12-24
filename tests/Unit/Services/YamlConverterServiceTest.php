<?php

namespace Tests\Unit\Services;

use App\Services\YamlConverterService;
use PHPUnit\Framework\TestCase;

class YamlConverterServiceTest extends TestCase
{
    private YamlConverterService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new YamlConverterService();
    }

    public function test_yaml_to_json_simple(): void
    {
        $yaml = "name: John\nage: 30";
        $result = $this->service->yamlToJson($yaml);

        $this->assertTrue($result['success']);
        $decoded = json_decode($result['result'], true);
        $this->assertEquals('John', $decoded['name']);
        $this->assertEquals(30, $decoded['age']);
    }

    public function test_yaml_to_json_nested(): void
    {
        $yaml = "person:\n  name: John\n  age: 30";
        $result = $this->service->yamlToJson($yaml);

        $this->assertTrue($result['success']);
        $decoded = json_decode($result['result'], true);
        $this->assertEquals('John', $decoded['person']['name']);
    }

    public function test_yaml_to_json_array(): void
    {
        $yaml = "items:\n  - apple\n  - banana";
        $result = $this->service->yamlToJson($yaml);

        $this->assertTrue($result['success']);
        $decoded = json_decode($result['result'], true);
        $this->assertEquals(['apple', 'banana'], $decoded['items']);
    }

    public function test_yaml_to_json_invalid_yaml(): void
    {
        $yaml = "invalid: yaml: syntax:";
        $result = $this->service->yamlToJson($yaml);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Invalid YAML', $result['error']);
    }

    public function test_json_to_yaml_simple(): void
    {
        $json = '{"name": "John", "age": 30}';
        $result = $this->service->jsonToYaml($json);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('name: John', $result['result']);
        $this->assertStringContainsString('age: 30', $result['result']);
    }

    public function test_json_to_yaml_nested(): void
    {
        $json = '{"person": {"name": "John"}}';
        $result = $this->service->jsonToYaml($json);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('person:', $result['result']);
        $this->assertStringContainsString('name: John', $result['result']);
    }

    public function test_json_to_yaml_invalid_json(): void
    {
        $json = '{invalid json}';
        $result = $this->service->jsonToYaml($json);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Invalid JSON', $result['error']);
    }

    public function test_json_to_yaml_custom_indent(): void
    {
        $json = '{"person": {"name": "John"}}';
        $result = $this->service->jsonToYaml($json, 4);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('    name:', $result['result']);
    }

    public function test_yaml_dates_become_iso_strings(): void
    {
        $result = $this->service->yamlToJson("day: 2026-01-01\ntime: 2026-01-01T10:00:00Z\nlist: [2026-02-03]");

        $this->assertSame(
            ['day' => '2026-01-01', 'time' => '2026-01-01T10:00:00Z', 'list' => ['2026-02-03']],
            json_decode($result['result'], true)
        );
    }

    public function test_empty_maps_and_lists_stay_different(): void
    {
        $json = $this->service->yamlToJson("map: {}\nlist: []")['result'];
        $this->assertStringContainsString('"map": {}', $json);
        $this->assertStringContainsString('"list": []', $json);

        $yaml = $this->service->jsonToYaml('{"map":{},"list":[]}')['result'];
        $this->assertStringContainsString('map: {', $yaml);
        $this->assertStringContainsString('list: []', $yaml);
    }

    public function test_numbers_keep_their_value(): void
    {
        $this->assertStringContainsString('1.0', $this->service->yamlToJson('version: 1.0')['result']);

        $yaml = $this->service->jsonToYaml('{"id":12345678901234567890,"price":1.50,"exp":1e3}')['result'];
        $this->assertStringContainsString('id: 12345678901234567890', $yaml);
        $this->assertStringContainsString('price: 1.50', $yaml);
        $this->assertStringContainsString('exp: 1000.0', $yaml);
    }

    public function test_values_json_cannot_represent_are_reported(): void
    {
        $result = $this->service->yamlToJson('limit: .inf');

        $this->assertFalse($result['success']);
    }
}
