@extends('layouts.app')

@section('title', 'Chmod Calculator - Octal & Symbolic Permissions | Dev Tools')
@section('meta_description', 'Free online chmod calculator. Convert Unix file permissions between octal (755) and symbolic (rwxr-xr-x), including setuid, setgid and sticky bit.')
@section('meta_keywords', 'chmod calculator, unix permissions, linux file permissions, chmod 755, chmod 644, octal permissions, rwx')

@section('content')
<div x-data="chmodCalculator()" class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Chmod Calculator</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Convert Unix file permissions between octal and symbolic notation</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
            <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                <thead>
                    <tr class="text-left">
                        <th scope="col" class="py-2 font-medium"><span class="sr-only">Class</span></th>
                        <th scope="col" class="py-2 font-medium">Read (4)</th>
                        <th scope="col" class="py-2 font-medium">Write (2)</th>
                        <th scope="col" class="py-2 font-medium">Execute (1)</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="group in groups" :key="group.name">
                        <tr class="border-t border-gray-200 dark:border-dark-border">
                            <th scope="row" class="py-3 text-left font-medium" x-text="group.name"></th>
                            <template x-for="bit in [4, 2, 1]" :key="bit">
                                <td class="py-3">
                                    <input
                                        type="checkbox"
                                        :checked="has(bit << group.shift)"
                                        @change="toggle(bit << group.shift)"
                                        :aria-label="group.name + ' ' + names[bit]"
                                        class="w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500"
                                    >
                                </td>
                            </template>
                        </tr>
                    </template>
                </tbody>
            </table>

            <fieldset class="mt-4 pt-4 border-t border-gray-200 dark:border-dark-border flex flex-wrap gap-4">
                <legend class="sr-only">Special bits</legend>
                <template x-for="special in specials" :key="special.name">
                    <label class="flex items-center space-x-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" :checked="has(special.bit)" @change="toggle(special.bit)" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                        <span x-text="special.name"></span>
                    </label>
                </template>
            </fieldset>
        </div>

        <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="octal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Octal</label>
                    <input id="octal" type="text" inputmode="numeric" maxlength="4" x-model="octal" @input="fromOctal()"
                        class="w-full p-3 font-mono text-lg border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100">
                </div>
                <div>
                    <label for="symbolic" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Symbolic</label>
                    <input id="symbolic" type="text" maxlength="10" x-model="symbolic" @input="fromSymbolic()"
                        class="w-full p-3 font-mono text-lg border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100">
                </div>
            </div>
            <p x-show="error" x-cloak x-text="error" role="alert" class="text-sm text-red-600 dark:text-red-400"></p>

            <div>
                <label for="filename" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File name</label>
                <input id="filename" type="text" x-model="file"
                    class="w-full p-2 font-mono text-sm border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100">
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Command</span>
                <div class="flex items-center justify-between gap-2 p-3 rounded-lg bg-gray-50 dark:bg-dark-bg">
                    <code class="font-mono text-sm text-gray-900 dark:text-gray-100 break-all" x-text="command"></code>
                    <button @click="DevTools.copyToClipboard(command, $event.currentTarget)" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Copy</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function chmodCalculator() {
    return {
        mode: 0o755,
        octal: '755',
        symbolic: 'rwxr-xr-x',
        file: 'file.txt',
        error: '',

        names: { 4: 'read', 2: 'write', 1: 'execute' },
        groups: [
            { name: 'Owner', shift: 6 },
            { name: 'Group', shift: 3 },
            { name: 'Others', shift: 0 }
        ],
        specials: [
            { name: 'setuid (4)', bit: 0o4000 },
            { name: 'setgid (2)', bit: 0o2000 },
            { name: 'sticky (1)', bit: 0o1000 }
        ],

        get command() {
            const name = this.file || 'file.txt';
            const safe = /^[\w@%+=:,.\/~-]+$/.test(name) ? name : `'${name.replace(/'/g, `'\\''`)}'`;
            return `chmod ${this.toOctal(this.mode)} ${safe}`;
        },

        has(bit) {
            return (this.mode & bit) !== 0;
        },

        toggle(bit) {
            this.mode ^= bit;
            this.error = '';
            this.octal = this.toOctal(this.mode);
            this.symbolic = this.toSymbolic(this.mode);
        },

        fromOctal() {
            if (!/^[0-7]{3,4}$/.test(this.octal)) {
                this.error = 'Enter 3 or 4 digits from 0 to 7.';
                return;
            }
            this.error = '';
            this.mode = parseInt(this.octal, 8);
            this.symbolic = this.toSymbolic(this.mode);
        },

        fromSymbolic() {
            // Accept ls -l output, which starts with the file type
            const text = this.symbolic.length === 10 ? this.symbolic.slice(1) : this.symbolic;
            if (!/^([r-][w-][xsS-]){2}[r-][w-][xtT-]$/.test(text)) {
                this.error = 'Enter 9 characters, such as rwxr-xr-x.';
                return;
            }
            this.error = '';
            this.mode = this.parseSymbolic(text);
            this.octal = this.toOctal(this.mode);
        },

        parseSymbolic(text) {
            let mode = 0;
            for (let i = 0; i < 9; i++) {
                const c = text[i];
                if ('rwxst'.includes(c)) mode |= 1 << (8 - i);
                if ('sStT'.includes(c)) mode |= [0o4000, 0o2000, 0o1000][(i - 2) / 3];
            }
            return mode;
        },

        toOctal(mode) {
            return mode.toString(8).padStart(3, '0');
        },

        toSymbolic(mode) {
            let text = '';
            for (let i = 0; i < 9; i++) {
                const on = (mode & (1 << (8 - i))) !== 0;
                const special = i % 3 === 2 && (mode & [0o4000, 0o2000, 0o1000][(i - 2) / 3]) !== 0;
                if (special) {
                    const letter = i === 8 ? 't' : 's';
                    text += on ? letter : letter.toUpperCase();
                } else {
                    text += on ? 'rwx'[i % 3] : '-';
                }
            }
            return text;
        }
    };
}
</script>
@endpush
