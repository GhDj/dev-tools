@extends('layouts.app')

@section('title', 'Subnet Calculator - IPv4 CIDR, Mask & Host Range | Dev Tools')
@section('meta_description', 'Free online IPv4 subnet calculator. Enter a CIDR such as 192.168.1.0/24 to get the network, broadcast, subnet mask, wildcard mask and usable host range.')
@section('meta_keywords', 'subnet calculator, cidr calculator, ip calculator, subnet mask, wildcard mask, ipv4 subnet, network address, broadcast address')

@section('content')
<div x-data="subnetCalculator()" class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Subnet Calculator</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Get the network range, masks and usable hosts of an IPv4 subnet</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back</a>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
        <label for="cidr" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">IPv4 address and prefix or mask</label>
        <input
            id="cidr"
            type="text"
            x-model="input"
            @input="calculate()"
            spellcheck="false"
            class="w-full p-3 font-mono text-lg border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
            placeholder="192.168.1.10/24"
        >
        <p x-show="error" x-cloak x-text="error" role="alert" class="mt-2 text-sm text-red-600 dark:text-red-400"></p>
        <div class="mt-3 flex flex-wrap gap-2">
            <template x-for="example in ['10.0.0.0/8', '172.16.0.0/12', '192.168.1.10/26', '10.0.0.5 255.255.252.0']" :key="example">
                <button
                    @click="input = example; calculate()"
                    x-text="example"
                    class="px-3 py-1.5 text-sm font-mono bg-gray-100 dark:bg-dark-bg text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-lg transition-colors"
                ></button>
            </template>
        </div>
    </div>

    <dl x-show="rows.length" class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border divide-y divide-gray-200 dark:divide-dark-border">
        <template x-for="row in rows" :key="row.label">
            <div class="flex items-center justify-between gap-4 px-4 py-3">
                <dt class="text-sm text-gray-600 dark:text-gray-400" x-text="row.label"></dt>
                <dd class="flex items-center gap-3">
                    <span class="font-mono text-sm text-right text-gray-900 dark:text-gray-100 break-all" x-text="row.value"></span>
                    <button @click="DevTools.copyToClipboard(row.value, $event.currentTarget)" :aria-label="'Copy ' + row.label" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Copy</button>
                </dd>
            </div>
        </template>
    </dl>
</div>
@endsection

@push('scripts')
<script>
function subnetCalculator() {
    return {
        input: '192.168.1.10/24',
        error: '',
        rows: [],

        init() {
            this.calculate();
        },

        calculate() {
            this.error = '';
            this.rows = [];
            if (!this.input.trim()) return;

            try {
                this.rows = this.describe(this.parse(this.input));
            } catch (e) {
                this.error = e.message;
            }
        },

        parse(text) {
            const match = text.trim().match(/^([\d.]+)(?:\s*\/\s*|\s+)([\d.]+)$/);
            if (!match) throw new Error('Enter an address with a prefix or mask, such as 192.168.1.10/24.');

            const address = this.toInt(match[1]);
            if (address === null) throw new Error(`"${match[1]}" is not a valid IPv4 address.`);

            if (!match[2].includes('.')) {
                const prefix = Number(match[2]);
                if (prefix > 32) throw new Error('The prefix must be between 0 and 32.');
                return { address, prefix };
            }

            const mask = this.toInt(match[2]);
            const prefix = mask === null ? -1 : mask.toString(2).replace(/0+$/, '').length;
            if (mask === null || (mask !== 0 && this.mask(prefix) !== mask)) {
                throw new Error(`"${match[2]}" is not a valid subnet mask.`);
            }
            return { address, prefix: mask === 0 ? 0 : prefix };
        },

        describe({ address, prefix }) {
            const mask = this.mask(prefix);
            const wildcard = ~mask >>> 0;
            const network = (address & mask) >>> 0;
            const last = (network | wildcard) >>> 0;
            const total = 2 ** (32 - prefix);
            // /31 is for point-to-point links (RFC 3021) and /32 is one host:
            // neither has a network or broadcast address to leave out.
            const small = prefix >= 31;
            const first = small ? network : network + 1;
            const end = small ? last : last - 1;

            return [
                { label: 'Network', value: `${this.toIp(network)}/${prefix}` },
                { label: 'Subnet mask', value: this.toIp(mask) },
                { label: 'Wildcard mask', value: this.toIp(wildcard) },
                { label: 'Usable host range', value: first === end ? this.toIp(first) : `${this.toIp(first)} - ${this.toIp(end)}` },
                { label: 'Usable hosts', value: (small ? total : total - 2).toLocaleString('en-US') },
                { label: 'Total addresses', value: total.toLocaleString('en-US') },
                { label: 'Broadcast', value: small ? 'None' : this.toIp(last) },
                { label: 'Address type', value: this.scope(address) }
            ];
        },

        // Shifting by 32 is a no-op in JavaScript, so /0 needs its own case
        mask(prefix) {
            return prefix === 0 ? 0 : (0xffffffff << (32 - prefix)) >>> 0;
        },

        toInt(ip) {
            const parts = ip.split('.');
            if (parts.length !== 4 || !parts.every(p => /^(0|[1-9]\d{0,2})$/.test(p) && Number(p) <= 255)) return null;
            return parts.reduce((n, p) => n * 256 + Number(p), 0);
        },

        toIp(int) {
            return [24, 16, 8, 0].map(shift => (int >>> shift) & 255).join('.');
        },

        scope(address) {
            const ranges = [
                ['10.0.0.0', 8, 'Private (RFC 1918)'],
                ['172.16.0.0', 12, 'Private (RFC 1918)'],
                ['192.168.0.0', 16, 'Private (RFC 1918)'],
                ['127.0.0.0', 8, 'Loopback'],
                ['169.254.0.0', 16, 'Link-local'],
                ['100.64.0.0', 10, 'Shared address space (carrier-grade NAT)'],
                ['192.0.2.0', 24, 'Documentation'],
                ['198.51.100.0', 24, 'Documentation'],
                ['203.0.113.0', 24, 'Documentation'],
                ['0.0.0.0', 8, 'Reserved ("this network")'],
                ['224.0.0.0', 4, 'Multicast'],
                ['240.0.0.0', 4, 'Reserved']
            ];
            const match = ranges.find(([base, prefix]) => ((address & this.mask(prefix)) >>> 0) === this.toInt(base));
            return match ? match[2] : 'Public';
        }
    };
}
</script>
@endpush
