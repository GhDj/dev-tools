<?php

namespace Tests\Feature;

use App\Support\ToolCatalog;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Covers what search and answer engines read: guides, structured data,
 * sitemap, llms.txt, robots.txt and canonical URLs.
 */
class DiscoveryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Do not depend on the .env in use
        config(['app.canonical_host' => 'dev-tools.online']);
    }

    public static function slugs(): array
    {
        $content = require dirname(__DIR__, 2) . '/resources/content/tools.php';

        return array_map(fn (string $slug) => [$slug], array_combine(array_keys($content), array_keys($content)));
    }

    public function test_catalog_and_tool_routes_match(): void
    {
        $routes = collect(Route::getRoutes()->getRoutesByName())
            ->keys()
            ->filter(fn (string $name) => str_starts_with($name, 'tools.'))
            ->map(fn (string $name) => substr($name, 6))
            ->sort()->values()->all();

        $slugs = collect(ToolCatalog::all())->keys()->sort()->values()->all();

        $this->assertSame($routes, $slugs);
    }

    #[DataProvider('slugs')]
    public function test_tool_page_has_guide_and_matching_schema(string $slug): void
    {
        $tool = ToolCatalog::find($slug);
        $html = $this->get(route($tool['route']))->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="' . route($tool['route']) . '">', $html);

        $this->assertSame(1, preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks));
        $graph = collect(json_decode($blocks[1][0], true, flags: JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type');

        $this->assertSame($tool['name'], $graph['WebApplication']['name']);
        $this->assertSame($tool['updated'], $graph['WebApplication']['dateModified']);

        // Structured data must not claim anything the page does not show
        $markup = preg_replace('#<script.*?</script>#s', '', $html);
        $this->assertSame(1, substr_count($markup, '<h1'), 'exactly one h1');
        $visible = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($markup), ENT_QUOTES | ENT_HTML5));
        $this->assertStringContainsString($graph['WebApplication']['description'], $visible);

        foreach ($graph['FAQPage']['mainEntity'] as $question) {
            $this->assertStringContainsString($question['name'], $visible);
            $this->assertStringContainsString($question['acceptedAnswer']['text'], $visible);
        }

        foreach ($tool['related'] as $related) {
            $this->assertNotNull(ToolCatalog::find($related), "unknown related tool: {$related}");
        }
    }

    #[DataProvider('slugs')]
    public function test_processing_claim_is_true(string $slug): void
    {
        $tool = ToolCatalog::find($slug);
        $view = file_get_contents(view($this->viewName($slug))->getPath());

        $this->assertSame($tool['runs'] === 'server', str_contains($view, '/api/v1/'));
    }

    #[DataProvider('slugs')]
    public function test_api_example_works(string $slug): void
    {
        $tool = ToolCatalog::find($slug);

        if (! isset($tool['api'])) {
            $this->assertSame('browser', $tool['runs']);

            return;
        }

        $response = $this->postJson($tool['api']['path'], $tool['api']['body'])->assertOk()->assertJson(['success' => true]);

        // The curl command on the page wraps the body in single quotes
        $this->assertStringNotContainsString("'", json_encode($tool['api']['body']));

        if (isset($tool['example'])) {
            $this->assertSame($tool['example']['output'], $response->json('result') ?? $response->json('hash'));
        }
    }

    public function test_home_page_lists_every_tool_in_schema(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $block);
        $graph = collect(json_decode($block[1], true, flags: JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type');

        $this->assertCount(count(ToolCatalog::all()), $graph['ItemList']['itemListElement']);
    }

    public function test_sitemap_lists_every_tool(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $xml = simplexml_load_string($response->getContent());

        $this->assertCount(count(ToolCatalog::all()) + 3, $xml->url);
        $response->assertSee('<loc>' . route('tools.chmod') . '</loc>', false);
        $response->assertSee('<lastmod>', false);
    }

    public function test_llms_txt_lists_every_tool(): void
    {
        $response = $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

        foreach (ToolCatalog::all() as $tool) {
            $response->assertSee("[{$tool['name']}](" . route($tool['route']) . ')', false);
        }
    }

    public function test_robots_txt_allows_crawling_and_names_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString("User-agent: *\nAllow: /", str_replace("\r\n", "\n", $robots));
        $this->assertStringContainsString('Sitemap: https://dev-tools.online/sitemap.xml', $robots);
    }

    public function test_www_redirects_to_the_canonical_host(): void
    {
        $this->get('https://www.dev-tools.online/tools/json?a=1')
            ->assertStatus(301)
            ->assertHeader('Location', 'https://dev-tools.online/tools/json?a=1');
    }

    public function test_http_request_gets_https_canonical(): void
    {
        $this->get('http://dev-tools.online/tools/json')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://dev-tools.online/tools/json">', false);
    }

    private function viewName(string $slug): string
    {
        return 'tools.' . ([
            'cron' => 'cron-parser',
            'lorem' => 'lorem-ipsum',
            'password' => 'password-generator',
        ][$slug] ?? $slug);
    }
}
