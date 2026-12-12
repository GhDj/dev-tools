# Dev Tools

> Free, open-source online utilities for developers at {{ url('/') }}. No signup. {{ count($tools) }} tools; each page states whether input is processed in the browser or on the server.

Created and maintained by Ghabri Djalel. Source code: https://github.com/GhDj/dev-tools

## Tools

@foreach($tools as $tool)
- [{!! $tool['name'] !!}]({{ route($tool['route']) }}): {!! $tool['answer'] !!} {!! \App\Support\ToolCatalog::processing($tool) !!}
@endforeach

## API

Free JSON API, no key. Send POST requests with `Content-Type: application/json` and `Accept: application/json`.

@foreach($tools as $tool)
@isset($tool['api'])
- {!! $tool['name'] !!}: `POST {{ url($tool['api']['path']) }}` with body `{!! json_encode($tool['api']['body'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}`
@endisset
@endforeach

## About

- [About]({{ route('about') }}): who makes Dev Tools and how it is built
- [Privacy]({{ route('privacy') }}): privacy policy
