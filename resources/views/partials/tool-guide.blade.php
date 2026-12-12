@php($inline = [\App\Support\ToolCatalog::class, 'inline'])
<article class="mt-12 max-w-4xl space-y-8 text-gray-700 dark:text-gray-300 leading-relaxed">
    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{ $tool['question'] }}</h2>
        <p>{{ $inline($tool['answer']) }}</p>
        <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
            Free, no signup. {{ \App\Support\ToolCatalog::processing($tool) }}
        </p>
    </section>

    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">How to use the {{ $tool['name'] }}</h2>
        <ol class="list-decimal list-inside space-y-1">
            @foreach($tool['steps'] as $step)
            <li>{{ $inline($step) }}</li>
            @endforeach
        </ol>
    </section>

    @isset($tool['example'])
    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Example</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach(['Input' => $tool['example']['input'], 'Output' => $tool['example']['output']] as $label => $code)
            <figure class="min-w-0">
                <figcaption class="text-sm font-medium mb-1">{{ $label }}</figcaption>
                <pre class="p-3 text-sm font-mono overflow-x-auto rounded-lg border border-gray-200 dark:border-dark-border bg-white dark:bg-dark-card"><code>{{ $code }}</code></pre>
            </figure>
            @endforeach
        </div>
    </section>
    @endisset

    @isset($tool['table'])
    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{ $tool['table']['title'] }}</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-gray-300 dark:border-dark-border text-gray-900 dark:text-white">
                        @foreach($tool['table']['head'] as $cell)
                        <th scope="col" class="py-2 pr-4 font-medium">{{ $cell }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($tool['table']['rows'] as $row)
                    <tr class="border-b border-gray-200 dark:border-dark-border">
                        @foreach($row as $cell)
                        <td class="py-2 pr-4 align-top">{{ $inline($cell) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endisset

    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Frequently asked questions</h2>
        <div class="space-y-4">
            @foreach($tool['faq'] as [$question, $answer])
            <div>
                <h3 class="font-medium text-gray-900 dark:text-white">{{ $inline($question) }}</h3>
                <p class="mt-1">{{ $inline($answer) }}</p>
            </div>
            @endforeach
        </div>
    </section>

    @isset($tool['api'])
    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Use it from the command line</h2>
        <p class="mb-3">The same conversion is available as a free JSON API. No key is needed.</p>
        <pre class="p-3 text-sm font-mono overflow-x-auto rounded-lg border border-gray-200 dark:border-dark-border bg-white dark:bg-dark-card"><code>curl -X POST {{ url($tool['api']['path']) }} \
  -H 'Content-Type: application/json' -H 'Accept: application/json' \
  -d '{{ json_encode($tool['api']['body'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}'</code></pre>
    </section>
    @endisset

    <section>
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Related tools</h2>
        <ul class="space-y-1">
            @foreach($tool['related'] as $slug)
            @php($related = \App\Support\ToolCatalog::find($slug))
            <li>
                <a href="{{ route($related['route']) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ $related['name'] }}</a>:
                {{ $related['description'] }}
            </li>
            @endforeach
        </ul>
    </section>

    <p class="text-sm text-gray-600 dark:text-gray-400">
        Maintained by <a href="https://github.com/GhDj" rel="author" class="text-indigo-600 dark:text-indigo-400 hover:underline">Ghabri Djalel</a>.
        Last updated <time datetime="{{ $tool['updated'] }}">{{ \Illuminate\Support\Carbon::parse($tool['updated'])->format('F j, Y') }}</time>.
        <a href="https://github.com/GhDj/dev-tools" class="text-indigo-600 dark:text-indigo-400 hover:underline">Source code on GitHub</a>.
    </p>
</article>
