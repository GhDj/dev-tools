@extends('layouts.app')

@section('title', 'HTTP Status Codes - List & Meanings | Dev Tools')
@section('meta_description', 'Searchable list of HTTP status codes with short explanations: 1xx informational, 2xx success, 3xx redirection, 4xx client errors and 5xx server errors.')
@section('meta_keywords', 'http status codes, http response codes, 404, 403, 401, 301 vs 302, 502 bad gateway, 422')

@section('content')
<div x-data="httpStatus()" class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">HTTP Status Codes</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">What each HTTP response code means</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back</a>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4 flex flex-wrap items-center gap-3">
        <input
            type="search"
            x-model="query"
            aria-label="Search status codes"
            placeholder="Search by code or word..."
            class="flex-1 min-w-48 p-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
        >
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by class">
            <template x-for="option in ['', '1', '2', '3', '4', '5']" :key="option">
                <button
                    @click="group = option"
                    :aria-pressed="group === option"
                    :class="group === option ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-dark-bg text-gray-700 dark:text-gray-300'"
                    class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
                    x-text="option ? option + 'xx' : 'All'"
                ></button>
            </template>
        </div>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
            <thead>
                <tr class="text-gray-900 dark:text-white">
                    <th scope="col" class="px-4 py-3 font-medium">Code</th>
                    <th scope="col" class="px-4 py-3 font-medium">Name</th>
                    <th scope="col" class="px-4 py-3 font-medium">Meaning</th>
                </tr>
            </thead>
            <tbody x-ref="rows">
                {{-- Rendered on the server so the list is readable without JavaScript --}}
                @foreach($codes as [$code, $name, $meaning])
                <tr
                    id="{{ $code }}"
                    data-search="{{ strtolower("$code $name $meaning") }}"
                    x-show="matches($el)"
                    class="border-t border-gray-200 dark:border-dark-border"
                >
                    <th scope="row" class="px-4 py-3 align-top font-mono font-semibold text-indigo-600 dark:text-indigo-400">
                        <a href="#{{ $code }}" class="hover:underline">{{ $code }}</a>
                    </th>
                    <td class="px-4 py-3 align-top font-medium text-gray-900 dark:text-white">{{ $name }}</td>
                    <td class="px-4 py-3 align-top">{{ $meaning }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p x-show="empty" x-cloak class="px-4 py-6 text-sm text-gray-600 dark:text-gray-400">No status code matches your search.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function httpStatus() {
    return {
        query: '',
        group: '',

        matches(row) {
            const text = row.dataset.search;
            return text.startsWith(this.group) && text.includes(this.query.trim().toLowerCase());
        },

        get empty() {
            return ![...this.$refs.rows.children].some(row => this.matches(row));
        }
    };
}
</script>
@endpush
