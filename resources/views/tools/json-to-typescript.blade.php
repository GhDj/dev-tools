@extends('layouts.app')

@section('title', 'JSON to TypeScript - Generate Interfaces & Types | Dev Tools')
@section('meta_description', 'Free online JSON to TypeScript converter. Generate interfaces or type aliases from a JSON sample, with nested types, optional fields and unions. Runs in your browser.')
@section('meta_keywords', 'json to typescript, json to ts, typescript interface generator, json to interface, typescript types from json')

@section('content')
<div x-data="jsonToTypescript()" class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">JSON to TypeScript</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Generate TypeScript interfaces or types from a JSON sample</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back</a>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4 flex flex-wrap items-center gap-4">
        <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 dark:text-gray-300">
            <span>Root name</span>
            <input
                type="text"
                x-model="rootName"
                @input="convert()"
                class="w-36 px-3 py-1.5 font-mono text-sm border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100"
            >
        </label>
        <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 dark:text-gray-300">
            <span>Declare as</span>
            <select
                x-model="style"
                @change="convert()"
                class="px-3 py-1.5 text-sm border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100"
            >
                <option value="interface">interface</option>
                <option value="type">type</option>
            </select>
        </label>
        <label class="flex items-center space-x-2 cursor-pointer">
            <input type="checkbox" x-model="exported" @change="convert()" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
            <span class="text-sm text-gray-700 dark:text-gray-300">Add <code>export</code></span>
        </label>
        <button @click="loadSample()" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Load sample</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
            <label for="json-input" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">JSON</label>
            <textarea
                id="json-input"
                x-model="input"
                @input.debounce.200ms="convert()"
                spellcheck="false"
                class="textarea-code w-full h-96 p-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"
                placeholder='{"id": 1, "name": "Ada"}'
            ></textarea>
            <p x-show="error" x-cloak x-text="error" role="alert" class="mt-2 text-sm text-red-600 dark:text-red-400"></p>
        </div>

        <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
            <div class="flex items-center justify-between mb-2">
                <label for="ts-output" class="block text-sm font-medium text-gray-700 dark:text-gray-300">TypeScript</label>
                <button
                    x-show="output"
                    x-cloak
                    @click="DevTools.copyToClipboard(output, $event.currentTarget)"
                    class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline"
                >Copy</button>
            </div>
            <textarea
                id="ts-output"
                :value="output"
                readonly
                spellcheck="false"
                class="textarea-code w-full h-96 p-3 border border-gray-300 dark:border-dark-border rounded-lg bg-gray-50 dark:bg-dark-bg text-gray-900 dark:text-gray-100 resize-none"
                placeholder="Types will appear here..."
            ></textarea>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function jsonToTypescript() {
    return {
        input: '',
        output: '',
        error: '',
        rootName: 'Root',
        style: 'interface',
        exported: true,

        builtInTypes: [
            'Array', 'ArrayBuffer', 'Awaited', 'BigInt', 'Boolean', 'DataView', 'Date', 'Error', 'Exclude',
            'Extract', 'Function', 'Intl', 'Iterable', 'Iterator', 'JSON', 'Map', 'Math', 'NonNullable',
            'Number', 'Object', 'Omit', 'Parameters', 'Partial', 'Pick', 'Promise', 'Proxy', 'Readonly',
            'Record', 'Reflect', 'RegExp', 'Required', 'ReturnType', 'Set', 'String', 'Symbol', 'WeakMap',
            'WeakRef', 'WeakSet'
        ],

        loadSample() {
            this.input = JSON.stringify({
                id: 42,
                name: 'Ada Lovelace',
                roles: ['admin', 'editor'],
                address: { city: 'London', postcode: null },
                orders: [
                    { id: 1, total: 19.99, coupon: 'WELCOME' },
                    { id: 2, total: 5 }
                ]
            }, null, 2);
            this.convert();
        },

        convert() {
            this.error = '';
            this.output = '';

            if (!this.input.trim()) return;

            let data;
            try {
                data = JSON.parse(this.input);
            } catch (e) {
                this.error = 'Invalid JSON: ' + e.message;
                return;
            }

            this.output = this.generate(data);
        },

        // A type is { kind: 'primitive', name }, { kind: 'array', items },
        // { kind: 'object', fields: Map<key, { type, optional }> },
        // { kind: 'union', types } or { kind: 'unknown' }.
        infer(value) {
            if (Array.isArray(value)) {
                return { kind: 'array', items: this.merge(value.map(v => this.infer(v))) };
            }
            if (value !== null && typeof value === 'object') {
                const fields = new Map();
                for (const [key, v] of Object.entries(value)) {
                    fields.set(key, { type: this.infer(v), optional: false });
                }
                return { kind: 'object', fields };
            }
            return { kind: 'primitive', name: value === null ? 'null' : typeof value };
        },

        // Combine the types seen for one position into a single type.
        merge(types) {
            const flat = types.flatMap(t => t.kind === 'union' ? t.types : [t]).filter(t => t.kind !== 'unknown');
            const objects = flat.filter(t => t.kind === 'object');
            const arrays = flat.filter(t => t.kind === 'array');
            const primitives = new Map(flat.filter(t => t.kind === 'primitive').map(t => [t.name, t]));
            const result = [...primitives.values()].filter(t => t.name !== 'null');

            if (arrays.length) {
                result.push({ kind: 'array', items: this.merge(arrays.map(a => a.items)) });
            }
            if (objects.length) {
                result.push(this.mergeObjects(objects));
            }
            if (primitives.has('null')) {
                result.push(primitives.get('null'));
            }

            if (result.length === 0) return { kind: 'unknown' };
            return result.length === 1 ? result[0] : { kind: 'union', types: result };
        },

        mergeObjects(objects) {
            const seen = new Map();
            for (const object of objects) {
                for (const [key, field] of object.fields) {
                    if (!seen.has(key)) seen.set(key, []);
                    seen.get(key).push(field);
                }
            }

            const fields = new Map();
            for (const [key, list] of seen) {
                fields.set(key, {
                    type: this.merge(list.map(f => f.type)),
                    optional: list.length < objects.length || list.some(f => f.optional)
                });
            }
            return { kind: 'object', fields };
        },

        generate(data) {
            const root = this.infer(data);
            const rootName = this.typeName(this.rootName) || 'Root';
            const declarations = [];
            const used = new Set([rootName]);
            const bySignature = new Map();
            const prefix = this.exported ? 'export ' : '';

            const declare = (type, hint) => {
                const signature = this.signature(type);
                if (bySignature.has(signature)) return bySignature.get(signature);

                // A key such as "date" must not redefine the built-in Date type
                if (hint !== rootName && this.builtInTypes.includes(hint)) hint += 'Type';

                let name = hint;
                if (hint !== rootName || declarations.length) {
                    for (let n = 2; used.has(name); n++) name = hint + n;
                }
                used.add(name);
                bySignature.set(signature, name);

                // Reserve the position so parents are printed before children
                const index = declarations.push('') - 1;
                const lines = [...type.fields].map(([key, field]) => {
                    const property = /^[A-Za-z_$][\w$]*$/.test(key) ? key : JSON.stringify(key);
                    return `  ${property}${field.optional ? '?' : ''}: ${render(field.type, this.typeName(key) || 'Item')};`;
                });
                const body = lines.length ? `{\n${lines.join('\n')}\n}` : '{}';
                declarations[index] = this.style === 'type'
                    ? `${prefix}type ${name} = ${body};`
                    : `${prefix}interface ${name} ${body}`;
                return name;
            };

            const render = (type, hint) => {
                switch (type.kind) {
                    case 'primitive': return type.name;
                    case 'object': return declare(type, hint);
                    case 'union': return type.types.map(t => render(t, hint)).join(' | ');
                    case 'array': {
                        const items = render(type.items, this.singular(hint));
                        return type.items.kind === 'union' ? `(${items})[]` : `${items}[]`;
                    }
                    default: return 'unknown';
                }
            };

            if (root.kind === 'object') {
                declare(root, rootName);
            } else {
                const index = declarations.push('') - 1;
                const itemHint = this.singular(rootName) === rootName ? rootName + 'Item' : this.singular(rootName);
                const items = root.kind === 'array' ? render(root.items, itemHint) : '';
                const body = root.kind === 'array'
                    ? (root.items.kind === 'union' ? `(${items})[]` : `${items}[]`)
                    : render(root, rootName);
                declarations[index] = `${prefix}type ${rootName} = ${body};`;
            }

            return declarations.join('\n\n');
        },

        signature(type) {
            switch (type.kind) {
                case 'primitive': return type.name;
                case 'array': return `[${this.signature(type.items)}]`;
                case 'union': return `(${type.types.map(t => this.signature(t)).sort().join('|')})`;
                case 'object': return '{' + [...type.fields]
                    .map(([key, f]) => JSON.stringify(key) + (f.optional ? '?' : '') + this.signature(f.type))
                    .sort().join(',') + '}';
                default: return 'unknown';
            }
        },

        // "order_items" -> "OrderItems"; '' when nothing usable is left
        typeName(key) {
            const name = key
                .split(/[^A-Za-z0-9]+/)
                .filter(Boolean)
                .map(w => w[0].toUpperCase() + w.slice(1))
                .join('');
            return /^\d/.test(name) ? '_' + name : name;
        },

        singular(name) {
            if (/[^aeiou]ies$/i.test(name)) return name.slice(0, -3) + 'y';
            if (/(ss|us|is|news|series)$/i.test(name)) return name;
            if (/(ch|sh|x|ss)es$/i.test(name)) return name.slice(0, -2);
            return /s$/i.test(name) && name.length > 1 ? name.slice(0, -1) : name;
        }
    };
}
</script>
@endpush
