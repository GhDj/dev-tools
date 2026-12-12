<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Single source of truth for the tools: the home page, about page, sitemap,
 * structured data, on-page guides and llms.txt are all rendered from it.
 *
 * Content lives in resources/content/tools.php, keyed by URL slug. The route
 * for slug "json" must be named "tools.json".
 */
class ToolCatalog
{
    private static ?array $tools = null;

    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        return self::$tools ??= collect(require resource_path('content/tools.php'))
            ->map(fn (array $tool, string $slug) => $tool + [
                'slug' => $slug,
                'route' => "tools.{$slug}",
                'faq' => [],
                'related' => [],
            ])
            ->all();
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /** The tool whose page is being rendered, if any. */
    public static function current(): ?array
    {
        $route = request()->route()?->getName() ?? '';

        return str_starts_with($route, 'tools.') ? self::find(substr($route, 6)) : null;
    }

    /** Where the tool processes its input, in one sentence. */
    public static function processing(array $tool): string
    {
        return $tool['runs'] === 'browser'
            ? 'Runs entirely in your browser; what you enter is not sent to our server.'
            : 'Input is sent over HTTPS to our server, processed in memory and returned; it is not saved.';
    }

    /** Escape guide text and turn `backticks` into <code>. */
    public static function inline(string $text): HtmlString
    {
        return new HtmlString(preg_replace(
            '/`([^`]+)`/',
            '<code class="px-1 py-0.5 rounded bg-gray-100 dark:bg-dark-bg font-mono text-[0.9em]">$1</code>',
            e($text),
        ));
    }

    /** Guide text without the backtick markers, for structured data. */
    public static function plain(string $text): string
    {
        return str_replace('`', '', $text);
    }

    /** schema.org graph for a tool page. FAQ entries must match the visible guide. */
    public static function schema(array $tool): array
    {
        $url = route($tool['route']);

        $graph = [
            [
                '@type' => 'WebApplication',
                '@id' => $url . '#app',
                'name' => $tool['name'],
                'description' => self::plain($tool['answer']),
                'url' => $url,
                'applicationCategory' => 'DeveloperApplication',
                'operatingSystem' => 'Any',
                'browserRequirements' => 'Requires JavaScript',
                'isAccessibleForFree' => true,
                'dateModified' => $tool['updated'],
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
                'author' => self::author(),
                'isPartOf' => ['@id' => url('/') . '#website'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Dev Tools', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $tool['name'], 'item' => $url],
                ],
            ],
        ];

        if ($tool['faq']) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $qa) => [
                    '@type' => 'Question',
                    'name' => self::plain($qa[0]),
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => self::plain($qa[1])],
                ], $tool['faq']),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** schema.org graph for the home page. */
    public static function homeSchema(): array
    {
        $position = 0;

        return ['@context' => 'https://schema.org', '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'name' => 'Dev Tools',
                'alternateName' => 'dev-tools.online',
                'url' => url('/'),
                'description' => 'Free, open-source online utilities for developers. No signup.',
                'author' => self::author(),
                'sameAs' => ['https://github.com/GhDj/dev-tools'],
            ],
            [
                '@type' => 'ItemList',
                'name' => 'Developer tools',
                'numberOfItems' => count(self::all()),
                'itemListElement' => array_values(array_map(function (array $tool) use (&$position) {
                    return [
                        '@type' => 'ListItem',
                        'position' => ++$position,
                        'name' => $tool['name'],
                        'url' => route($tool['route']),
                    ];
                }, self::all())),
            ],
        ]];
    }

    private static function author(): array
    {
        return ['@type' => 'Person', 'name' => 'Ghabri Djalel', 'url' => 'https://github.com/GhDj'];
    }
}
