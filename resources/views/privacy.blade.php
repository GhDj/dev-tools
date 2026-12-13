@extends('layouts.app')

@section('title', 'Privacy Policy - Dev Tools')

@section('meta_description', 'Privacy Policy for Dev Tools. What you type into the tools is not stored. See which analytics, cookies and third-party services the site uses.')

@section('meta_keywords', 'privacy policy, dev tools privacy, data protection, cookies, analytics')

@push('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebPage",
    "name": "Privacy Policy",
    "description": "Privacy Policy for Dev Tools - Free online developer utilities",
    "url": "{{ route('privacy') }}",
    "isPartOf": {
        "@@type": "WebSite",
        "name": "Dev Tools",
        "url": "{{ url('/') }}"
    }
}
</script>
@endpush

@section('content')
@php
    // Describe what the tracker is configured to do, so this page cannot drift from it.
    $tracker = config('visitor-tracker');
    $gdprSafe = $tracker['privacy']['gdpr_safe_mode'];
    $geoProvider = ['ip-api' => 'ip-api.com', 'ipinfo' => 'ipinfo.io', 'ipapi' => 'ipapi.co'][$tracker['geolocation']['provider']] ?? null;
    $geolocation = $tracker['enabled'] && $tracker['geolocation']['enabled'] && $geoProvider;
@endphp
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Tools
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Privacy Policy</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Last updated: December 13, 2026</p>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-xl shadow-sm border border-gray-200 dark:border-dark-border p-6 sm:p-8 space-y-8">

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Overview</h2>
            <p class="text-gray-700 dark:text-gray-300">
                Dev Tools is committed to protecting your privacy. This policy explains how we handle information when you use our free online developer utilities at <strong>dev-tools.online</strong>.
            </p>
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                <strong>The short version:</strong> What you type into the tools is not stored. We collect limited statistics about page visits. Google Analytics is used only if you accept it.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">What We Don't Do</h2>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-2">
                <li>We do <strong>not</strong> require user accounts or registration</li>
                <li>We do <strong>not</strong> store the data you enter into our tools</li>
                <li>We do <strong>not</strong> include your tool input in our visitor statistics</li>
                <li>We do <strong>not</strong> sell your information</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">How Our Tools Work</h2>
            <p class="text-gray-700 dark:text-gray-300">
                Some tools run entirely in your browser. Others send your input to our server, which returns the result. Each tool page says which applies. For tools that use our server:
            </p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-2 mt-3">
                <li>Your input is sent over HTTPS</li>
                <li>It is processed in memory to produce the result</li>
                <li>It is not saved afterwards</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Local Storage</h2>
            <p class="text-gray-700 dark:text-gray-300">
                We use your browser's local storage only to remember your theme preference (dark/light mode) and your choice about Google Analytics. This data never leaves your device and can be cleared by clearing your browser data.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Visitor Statistics</h2>
            @if ($tracker['enabled'])
            <p class="text-gray-700 dark:text-gray-300">
                We run our own visitor statistics to see which tools are used. For each page visit we store:
            </p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-2 mt-3">
                <li>The page address, the time, and the page that linked to it</li>
                <li>Your browser, operating system and device type</li>
                @if ($gdprSafe)
                <li>A random session identifier</li>
                @else
                <li>A random visitor identifier, kept in a cookie so that we can recognize repeat visits</li>
                <li>Your browser's full user agent string</li>
                @if ($tracker['privacy']['anonymize_ip'])
                <li>A shortened IP address, with the last part removed</li>
                @else
                <li>Your IP address</li>
                @endif
                @endif
                @if ($geolocation)
                <li>Your approximate location: {{ $gdprSafe ? 'country only' : 'country, region, city and approximate coordinates' }}</li>
                @endif
            </ul>
            @if ($geolocation)
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                To find that location, our server sends your full IP address to <strong>{{ $geoProvider }}</strong> and keeps the result for {{ $tracker['geolocation']['cache_days'] }} days to avoid repeated lookups.
            </p>
            @endif
            @if ((int) $tracker['retention']['days'] > 0)
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                Records are deleted automatically once they are more than {{ (int) $tracker['retention']['days'] }} days old.
            </p>
            @else
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                We do not currently delete these records on a fixed schedule.
            </p>
            @endif
            @if ($tracker['privacy']['respect_dnt'])
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                If your browser sends a Do Not Track or Global Privacy Control signal, our own statistics do not record your visit.
            </p>
            @endif
            @else
            <p class="text-gray-700 dark:text-gray-300">
                Our own visitor statistics are currently turned off.
            </p>
            @endif
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Google Analytics</h2>
            <p class="text-gray-700 dark:text-gray-300">
                If you accept, we also use Google Analytics. Nothing is loaded from Google Analytics until then. Once accepted, it loads a script from Google and sets its own cookies, and Google receives information such as the pages you visit, your browser and device, your approximate location and the site that referred you.
            </p>
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                You can <button type="button" data-analytics-settings class="cursor-pointer text-indigo-600 dark:text-indigo-400 hover:underline">change your choice</button> at any time. Declining also removes the Google Analytics cookies from this site. If your browser sends a Do Not Track or Global Privacy Control signal, we treat it as a no and do not ask.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Cookies</h2>
            <p class="text-gray-700 dark:text-gray-300">
                This site uses the following cookies:
            </p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-2 mt-3">
                <li><strong>{{ config('session.cookie') }}</strong> and <strong>XSRF-TOKEN</strong> - needed for the site's session and security; they expire after {{ config('session.lifetime') }} minutes</li>
                @if ($tracker['enabled'] && ! $gdprSafe)
                <li><strong>{{ $tracker['cookie']['name'] }}</strong> - a random identifier for our visitor statistics; it expires after {{ intdiv($tracker['cookie']['expiration'], 1440) }} days</li>
                @endif
                <li><strong>_ga</strong> and <strong>_ga_*</strong> - set by Google Analytics to tell visitors apart, only if you accept; they last up to two years</li>
            </ul>
            <p class="text-gray-700 dark:text-gray-300 mt-3">
                You can delete or block cookies in your browser settings.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Third-Party Services</h2>
            <p class="text-gray-700 dark:text-gray-300">
                These services receive your IP address and browser details when you use the site:
            </p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-2 mt-3">
                <li><strong>Cloudflare</strong> - delivers and protects the site, and hosts code libraries used by the Code Editor and QR Code Generator (<a href="https://www.cloudflare.com/privacypolicy/" target="_blank" rel="noopener noreferrer" class="text-indigo-600 dark:text-indigo-400 hover:underline">privacy policy</a>)</li>
                <li><strong>Google Analytics</strong> - usage statistics, only if you accept (<a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer" class="text-indigo-600 dark:text-indigo-400 hover:underline">privacy policy</a>)</li>
                <li><strong>Our hosting provider, OVHcloud</strong> - runs the server and may keep access logs</li>
                @if ($geolocation)
                <li><strong>{{ $geoProvider }}</strong> - receives your IP address only, to look up its location</li>
                @endif
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Security</h2>
            <p class="text-gray-700 dark:text-gray-300">
                We take security seriously:
            </p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-2 mt-3">
                <li>The site and its API are available over HTTPS</li>
                <li>We use Cloudflare for DDoS protection and security</li>
                <li>Our application follows security best practices</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Children's Privacy</h2>
            <p class="text-gray-700 dark:text-gray-300">
                Our service is intended for developers and professionals. We do not knowingly collect any information from children under 13 years of age.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Changes to This Policy</h2>
            <p class="text-gray-700 dark:text-gray-300">
                We may update this privacy policy from time to time. Any changes will be posted on this page with an updated revision date.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Contact</h2>
            <p class="text-gray-700 dark:text-gray-300">
                If you have any questions about this privacy policy, you can reach us through our GitHub repository:
                <a href="https://github.com/GhDj/dev-tools" target="_blank" rel="noopener noreferrer" class="text-indigo-600 dark:text-indigo-400 hover:underline">github.com/GhDj/dev-tools</a>
            </p>
        </section>

    </div>
</div>
@endsection
