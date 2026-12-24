@extends('layouts.app')

@section('title', 'Cron Expression Parser - Explain & Validate Cron Jobs | Dev Tools')
@section('meta_description', 'Free online cron expression parser. Understand cron syntax, validate expressions, see next run times, and get human-readable explanations of your cron schedules.')
@section('meta_keywords', 'cron parser, cron expression, cron validator, cron schedule, crontab, cron syntax, cron job, cron generator, cron explainer, cron next run')

@section('content')
<div x-data="cronParser()" class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Cron Expression Parser</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Parse and explain cron expressions with next run times</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cron Expression</label>
                <div class="flex gap-2">
                    <input
                        type="text"
                        x-model="expression"
                        @input="parse()"
                        class="flex-1 p-3 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-dark-bg text-gray-900 dark:text-gray-100 font-mono text-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        placeholder="* * * * *"
                    >
                    <button
                        @click="clear()"
                        class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors"
                        title="Clear"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-5 gap-2 text-center text-xs">
                    <template x-for="(field, index) in fields" :key="index">
                        <div class="space-y-1">
                            <div
                                class="p-2 rounded font-mono text-sm"
                                :class="parsed.valid ? 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : 'bg-gray-100 dark:bg-gray-800 text-gray-500'"
                                x-text="parsed.parts[index] || field.placeholder"
                            ></div>
                            <div class="text-gray-500 dark:text-gray-400" x-text="field.name"></div>
                        </div>
                    </template>
                </div>
            </div>

            <div x-show="parsed.valid" class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Human Readable</h2>
                <p class="text-lg text-indigo-600 dark:text-indigo-400 font-medium" x-text="parsed.description"></p>
            </div>

            <div x-show="parsed.error" class="bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800 p-4">
                <div class="flex items-center gap-2 text-red-700 dark:text-red-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span x-text="parsed.error"></span>
                </div>
            </div>

            <div x-show="parsed.valid" class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Field Breakdown</h2>
                <div class="space-y-3">
                    <template x-for="(field, index) in fields" :key="'breakdown-' + index">
                        <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-dark-bg rounded-lg">
                            <div class="flex-shrink-0 w-24 text-sm font-medium text-gray-700 dark:text-gray-300" x-text="field.name"></div>
                            <div class="flex-shrink-0 w-16 font-mono text-sm text-indigo-600 dark:text-indigo-400" x-text="parsed.parts[index]"></div>
                            <div class="flex-1 text-sm text-gray-600 dark:text-gray-400" x-text="parsed.explanations[index]"></div>
                        </div>
                    </template>
                </div>
            </div>

            <div x-show="parsed.valid" class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Next Run Times</h2>
                <div class="space-y-2">
                    <template x-for="(time, index) in nextRuns" :key="'run-' + index">
                        <div class="flex items-center justify-between p-2 rounded" :class="index === 0 ? 'bg-green-50 dark:bg-green-900/20' : 'bg-gray-50 dark:bg-dark-bg'">
                            <span class="text-sm text-gray-600 dark:text-gray-400" x-text="'Run #' + (index + 1)"></span>
                            <span class="font-mono text-sm" :class="index === 0 ? 'text-green-600 dark:text-green-400' : 'text-gray-700 dark:text-gray-300'" x-text="time"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Common Patterns</h2>
                <div class="space-y-2">
                    <template x-for="pattern in commonPatterns" :key="pattern.expression">
                        <button
                            @click="expression = pattern.expression; parse()"
                            class="w-full text-left p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-bg transition-colors"
                        >
                            <div class="font-mono text-sm text-indigo-600 dark:text-indigo-400" x-text="pattern.expression"></div>
                            <div class="text-xs text-gray-500 dark:text-gray-400" x-text="pattern.description"></div>
                        </button>
                    </template>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-card rounded-lg border border-gray-200 dark:border-dark-border p-4">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Syntax Reference</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <h3 class="font-medium text-gray-700 dark:text-gray-300 mb-1">Field Values</h3>
                        <table class="w-full text-xs">
                            <tbody class="divide-y divide-gray-200 dark:divide-dark-border">
                                <tr>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Minute</td>
                                    <td class="py-1 font-mono text-gray-700 dark:text-gray-300">0-59</td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Hour</td>
                                    <td class="py-1 font-mono text-gray-700 dark:text-gray-300">0-23</td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Day of Month</td>
                                    <td class="py-1 font-mono text-gray-700 dark:text-gray-300">1-31</td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Month</td>
                                    <td class="py-1 font-mono text-gray-700 dark:text-gray-300">1-12</td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Day of Week</td>
                                    <td class="py-1 font-mono text-gray-700 dark:text-gray-300">0-6 (Sun-Sat)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-700 dark:text-gray-300 mb-1">Special Characters</h3>
                        <table class="w-full text-xs">
                            <tbody class="divide-y divide-gray-200 dark:divide-dark-border">
                                <tr>
                                    <td class="py-1 font-mono text-indigo-600 dark:text-indigo-400">*</td>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Any value</td>
                                </tr>
                                <tr>
                                    <td class="py-1 font-mono text-indigo-600 dark:text-indigo-400">,</td>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Value list (1,3,5)</td>
                                </tr>
                                <tr>
                                    <td class="py-1 font-mono text-indigo-600 dark:text-indigo-400">-</td>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Range (1-5)</td>
                                </tr>
                                <tr>
                                    <td class="py-1 font-mono text-indigo-600 dark:text-indigo-400">/</td>
                                    <td class="py-1 text-gray-500 dark:text-gray-400">Step (*/15)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function cronParser() {
    return {
        expression: '0 9 * * 1-5',
        fields: [
            { name: 'Minute', unit: 'minute', placeholder: '*', min: 0, max: 59 },
            { name: 'Hour', unit: 'hour', placeholder: '*', min: 0, max: 23 },
            { name: 'Day (Month)', unit: 'day of the month', placeholder: '*', min: 1, max: 31 },
            { name: 'Month', unit: 'month', placeholder: '*', min: 1, max: 12 },
            { name: 'Day (Week)', unit: 'day of the week', placeholder: '*', min: 0, max: 6 }
        ],
        parsed: {
            valid: false,
            parts: [],
            description: '',
            explanations: [],
            error: ''
        },
        nextRuns: [],
        commonPatterns: [
            { expression: '* * * * *', description: 'Every minute' },
            { expression: '*/5 * * * *', description: 'Every 5 minutes' },
            { expression: '0 * * * *', description: 'Every hour' },
            { expression: '0 0 * * *', description: 'Every day at midnight' },
            { expression: '0 9 * * 1-5', description: 'Weekdays at 9 AM' },
            { expression: '0 0 * * 0', description: 'Every Sunday at midnight' },
            { expression: '0 0 1 * *', description: 'First day of every month' },
            { expression: '0 0 1 1 *', description: 'Every January 1st' },
            { expression: '*/15 * * * *', description: 'Every 15 minutes' },
            { expression: '0 */2 * * *', description: 'Every 2 hours' },
            { expression: '0 9,17 * * *', description: 'At 9 AM and 5 PM' },
            { expression: '30 4 1,15 * *', description: '4:30 AM on 1st and 15th' }
        ],

        init() {
            this.parse();
        },

        clear() {
            this.expression = '';
            this.parsed = { valid: false, parts: [], description: '', explanations: [], error: '' };
            this.nextRuns = [];
        },

        parse() {
            const expr = this.expression.trim();
            if (!expr) {
                this.parsed = { valid: false, parts: [], description: '', explanations: [], error: '' };
                this.nextRuns = [];
                return;
            }

            const parts = expr.split(/\s+/);
            if (parts.length !== 5) {
                this.parsed = {
                    valid: false,
                    parts: parts,
                    description: '',
                    explanations: [],
                    error: `Expected 5 fields, got ${parts.length}. Format: minute hour day month weekday`
                };
                this.nextRuns = [];
                return;
            }

            const validations = parts.map((part, index) => this.validateField(part, this.fields[index]));
            const errors = validations.filter(v => v !== true);

            if (errors.length > 0) {
                this.parsed = {
                    valid: false,
                    parts: parts,
                    description: '',
                    explanations: [],
                    error: errors[0]
                };
                this.nextRuns = [];
                return;
            }

            const explanations = parts.map((part, index) => this.explainField(part, this.fields[index]));
            const description = this.generateDescription(parts);

            this.parsed = {
                valid: true,
                parts: parts,
                description: description,
                explanations: explanations,
                error: ''
            };

            this.calculateNextRuns(parts);
        },

        validateField(value, field) {
            if (value === '*') return true;

            // Check for step values (*/n or n/m)
            if (value.includes('/')) {
                const [base, step] = value.split('/');
                if (base !== '*' && !this.isValidValue(base, field)) {
                    return `Invalid base value "${base}" for ${field.name}`;
                }
                if (!/^\d+$/.test(step) || parseInt(step) < 1) {
                    return `Invalid step value "${step}" for ${field.name}`;
                }
                return true;
            }

            // Check for ranges (n-m)
            if (value.includes('-') && !value.includes(',')) {
                const [start, end] = value.split('-');
                if (!this.isValidValue(start, field) || !this.isValidValue(end, field)) {
                    return `Invalid range "${value}" for ${field.name}`;
                }
                if (parseInt(start) > parseInt(end)) {
                    return `Invalid range "${value}" for ${field.name}: start > end`;
                }
                return true;
            }

            // Check for lists (n,m,o)
            if (value.includes(',')) {
                const values = value.split(',');
                for (const v of values) {
                    if (v.includes('-')) {
                        const [start, end] = v.split('-');
                        if (!this.isValidValue(start, field) || !this.isValidValue(end, field)) {
                            return `Invalid range "${v}" in list for ${field.name}`;
                        }
                    } else if (!this.isValidValue(v, field)) {
                        return `Invalid value "${v}" in list for ${field.name}`;
                    }
                }
                return true;
            }

            // Single value
            if (!this.isValidValue(value, field)) {
                return `Value "${value}" out of range for ${field.name} (${field.min}-${field.max})`;
            }

            return true;
        },

        isValidValue(value, field) {
            if (!/^\d+$/.test(value)) return false;
            const num = parseInt(value);
            return num >= field.min && num <= field.max;
        },

        explainField(value, field) {
            if (value === '*') return `Every ${field.unit}`;

            const names = {
                'Day (Week)': v => this.getDayName(v),
                'Month': v => this.getMonthName(v)
            }[field.name] || (v => v);

            if (value.includes('/')) {
                const [base, step] = value.split('/');
                const every = parseInt(step) === 1 ? `Every ${field.unit}` : `Every ${this.ordinal(step)} ${field.unit}`;
                return base === '*' ? every : `${every}, starting at ${names(base)}`;
            }

            const text = this.describeList(value, names);
            if (names(field.min) !== field.min) return text;
            return value.includes('-') && !value.includes(',') ? `From ${text}` : `At ${text}`;
        },

        getDayName(num) {
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days[parseInt(num)] || num;
        },

        getMonthName(num) {
            const months = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            return months[parseInt(num)] || num;
        },

        joinWords(items) {
            return items.length > 1 ? `${items.slice(0, -1).join(', ')} and ${items[items.length - 1]}` : items[0];
        },

        ordinal(number) {
            const n = parseInt(number);
            const suffix = n % 100 >= 11 && n % 100 <= 13 ? 'th' : ({ 1: 'st', 2: 'nd', 3: 'rd' }[n % 10] || 'th');
            return `${n}${suffix}`;
        },

        // "1-3,5" -> "Monday through Wednesday and Friday"
        describeList(value, name) {
            return this.joinWords(value.split(',').map(part => part.split('-').map(name).join(' through ')));
        },

        // The values a step selects: "*/20" -> "0,20,40"
        expandStep(value, min, max) {
            const matching = [];
            for (let n = min; n <= max; n++) {
                if (this.matchesField(n, value, min, max)) matching.push(n);
            }
            return matching.join(',');
        },

        formatTime(hour, minute) {
            const h = parseInt(hour);
            return `${h % 12 || 12}:${String(minute).padStart(2, '0')} ${h >= 12 ? 'PM' : 'AM'}`;
        },

        generateDescription(parts) {
            // */1 means every value
            const [minute, hour, dayOfMonth, month, dayOfWeek] = parts.map(value => value === '*/1' ? '*' : value);

            return this.describeTime(minute, hour)
                + this.describeDate(dayOfMonth, month)
                + this.describeWeekday(dayOfWeek, dayOfMonth);
        },

        describeTime(minute, hour) {
            // Steps that select only a few values are clearer as a list
            if (minute.includes('/') && (!minute.startsWith('*') || parseInt(minute.split('/')[1]) > 30)) {
                minute = this.expandStep(minute, 0, 59);
            }
            if (hour.includes('/') && (!hour.startsWith('*') || parseInt(hour.split('/')[1]) > 12)) {
                hour = this.expandStep(hour, 0, 23);
            }

            const oneMinute = /^\d+$/.test(minute);
            const plainHours = /^[\d,]+$/.test(hour);

            if (oneMinute && plainHours) {
                return `At ${this.joinWords(hour.split(',').map(h => this.formatTime(h, minute)))}`;
            }

            let text;
            if (minute === '*') {
                text = 'Every minute';
            } else if (minute.includes('/')) {
                text = `Every ${minute.split('/')[1]} minutes`;
            } else {
                text = `At minute${oneMinute ? '' : 's'} ${this.describeList(minute, v => v)}`;
            }

            if (hour === '*') {
                return minute === '*' || minute.includes('/') ? text : `${text} of every hour`;
            }
            if (hour.includes('/')) {
                return `${text} ${minute.includes('/') || minute === '*' ? 'during every' : 'of every'} ${this.ordinal(hour.split('/')[1])} hour`;
            }

            // An hour covers all its minutes: 9-17 runs until 5:59 PM
            const spans = hour.split(',').map(part => {
                const [first, last = first] = part.split('-');
                return `${this.formatTime(first, 0)} to ${this.formatTime(last, 59)}`;
            });
            return `${text}${minute === '*' || minute.includes('/') ? '' : ' of every hour'}, from ${this.joinWords(spans)}`;
        },

        describeDate(dayOfMonth, month) {
            const monthName = v => this.getMonthName(v);

            if (/^\d+$/.test(dayOfMonth) && /^\d+$/.test(month)) {
                return ` on ${monthName(month)} ${dayOfMonth}`;
            }

            let text = '';
            if (dayOfMonth.startsWith('*/')) {
                text = ` on every ${this.ordinal(dayOfMonth.split('/')[1])} day of the month`;
            } else if (dayOfMonth !== '*') {
                const days = dayOfMonth.includes('/') ? this.expandStep(dayOfMonth, 1, 31) : dayOfMonth;
                text = ` on day${/^\d+$/.test(days) ? '' : 's'} ${this.describeList(days, v => v)} of the month`;
            }

            if (month !== '*') {
                const months = month.includes('/') ? this.expandStep(month, 1, 12) : month;
                text += `${text ? ',' : ''} in ${this.describeList(months, monthName)}`;
            }
            return text;
        },

        describeWeekday(dayOfWeek, dayOfMonth) {
            if (dayOfWeek === '*') return '';

            const days = dayOfWeek.includes('/') ? this.expandStep(dayOfWeek, 0, 6) : dayOfWeek;
            // Either day field may match when both are restricted
            const either = !dayOfMonth.startsWith('*') && !dayOfWeek.startsWith('*');
            const range = days.includes('-');

            return `${either ? ', or ' : ', '}${range ? '' : 'on '}${this.describeList(days, v => this.getDayName(v))}`;
        },

        calculateNextRuns(parts) {
            const [minute, hour] = parts;
            const runs = [];
            const start = new Date();
            start.setSeconds(0, 0);
            start.setMinutes(start.getMinutes() + 1);

            // Walk day by day so monthly, yearly and leap-day schedules resolve.
            const maxDays = 366 * 25;

            for (let d = 0; d < maxDays && runs.length < 5; d++) {
                const day = new Date(start.getFullYear(), start.getMonth(), start.getDate() + d);
                if (!this.matchesDay(day, parts)) continue;

                for (let h = 0; h < 24 && runs.length < 5; h++) {
                    if (!this.matchesField(h, hour, 0, 23)) continue;

                    for (let m = 0; m < 60 && runs.length < 5; m++) {
                        if (!this.matchesField(m, minute, 0, 59)) continue;

                        const run = new Date(day.getFullYear(), day.getMonth(), day.getDate(), h, m);
                        // Skip past times and hours that don't exist (DST change)
                        if (run >= start && run.getHours() === h) {
                            runs.push(this.formatDate(run));
                        }
                    }
                }
            }

            this.nextRuns = runs;
        },

        matchesDay(date, parts) {
            const [, , dayOfMonth, month, dayOfWeek] = parts;

            if (!this.matchesField(date.getMonth() + 1, month, 1, 12)) return false;

            const domMatch = this.matchesField(date.getDate(), dayOfMonth, 1, 31);
            const dowMatch = this.matchesField(date.getDay(), dayOfWeek, 0, 6);

            // Standard cron: when both day fields are restricted, either may match.
            if (!dayOfMonth.startsWith('*') && !dayOfWeek.startsWith('*')) {
                return domMatch || dowMatch;
            }

            return domMatch && dowMatch;
        },

        matchesField(value, pattern, min, max) {
            if (pattern === '*') return true;

            if (pattern.includes('/')) {
                const [base, step] = pattern.split('/');
                const stepNum = parseInt(step);
                const startVal = base === '*' ? min : parseInt(base);
                return (value - startVal) % stepNum === 0 && value >= startVal;
            }

            if (pattern.includes(',')) {
                const values = pattern.split(',');
                for (const v of values) {
                    if (v.includes('-')) {
                        const [start, end] = v.split('-').map(Number);
                        if (value >= start && value <= end) return true;
                    } else if (parseInt(v) === value) {
                        return true;
                    }
                }
                return false;
            }

            if (pattern.includes('-')) {
                const [start, end] = pattern.split('-').map(Number);
                return value >= start && value <= end;
            }

            return parseInt(pattern) === value;
        },

        formatDate(date) {
            const options = {
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            };
            return date.toLocaleString('en-US', options);
        }
    };
}
</script>
@endpush
