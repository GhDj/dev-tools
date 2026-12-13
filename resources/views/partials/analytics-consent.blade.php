{{-- Google Analytics, loaded only after the visitor accepts. Self-contained: the code editor layout has no Tailwind or Alpine. --}}
<style>
    #analytics-consent { position: fixed; left: 1rem; right: 1rem; bottom: 1rem; z-index: 1000; max-width: 26rem; margin: 0 auto 0 0; padding: 1rem; border: 1px solid #334155; border-radius: .75rem; background: #1e293b; color: #f1f5f9; font: 14px/1.5 ui-sans-serif, system-ui, sans-serif; box-shadow: 0 10px 25px rgba(0, 0, 0, .35); }
    #analytics-consent[hidden] { display: none; }
    #analytics-consent p { margin: 0 0 .75rem; }
    #analytics-consent a { color: #a5b4fc; text-decoration: underline; }
    #analytics-consent div { display: flex; gap: .5rem; }
    #analytics-consent button { flex: 1; padding: .5rem .75rem; border: 1px solid #818cf8; border-radius: .5rem; background: transparent; color: #f1f5f9; font: inherit; font-weight: 600; cursor: pointer; }
    #analytics-consent button:hover { background: #334155; }
    #analytics-consent button:focus-visible { outline: 2px solid #a5b4fc; outline-offset: 2px; }
</style>
<section id="analytics-consent" aria-label="Analytics cookies" hidden>
    <p>May we use Google Analytics cookies to see which tools are useful? The tools work either way. <a href="{{ route('privacy') }}">Privacy policy</a></p>
    <div>
        <button type="button" data-consent="denied">Decline</button>
        <button type="button" data-consent="granted">Accept</button>
    </div>
</section>
<script>
    (() => {
        const id = 'G-99SGEVL1J9';
        const key = 'analyticsConsent';
        const banner = document.getElementById('analytics-consent');
        const optedOut = navigator.globalPrivacyControl === true || navigator.doNotTrack === '1';
        let choice = null;

        try { choice = localStorage.getItem(key); } catch (e) { /* storage blocked: ask again next time */ }

        function load() {
            window['ga-disable-' + id] = false;
            if (window.gtag) return;
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { dataLayer.push(arguments); };
            gtag('js', new Date());
            gtag('config', id);
            const script = document.createElement('script');
            script.async = true;
            script.src = 'https://www.googletagmanager.com/gtag/js?id=' + id;
            document.head.appendChild(script);
        }

        function unload() {
            window['ga-disable-' + id] = true;
            const expired = '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            document.cookie.split('; ').map(c => c.split('=')[0]).filter(n => /^_ga(_|$)/.test(n)).forEach(name => {
                document.cookie = name + expired;
                document.cookie = name + expired + '; domain=.' + location.hostname.replace(/^www\./, '');
            });
        }

        banner.addEventListener('click', e => {
            const value = e.target.dataset.consent;
            if (!value) return;
            try { localStorage.setItem(key, value); } catch (err) { /* applies to this page only */ }
            banner.hidden = true;
            value === 'granted' ? load() : unload();
        });

        document.addEventListener('click', e => {
            if (!e.target.closest('[data-analytics-settings]')) return;
            banner.hidden = false;
            banner.querySelector('button').focus();
        });

        if (choice === 'granted') load();
        else {
            unload();
            banner.hidden = choice === 'denied' || optedOut;
        }
    })();
</script>
