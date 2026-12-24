<?php

/*
 * Tool content, keyed by URL slug. Read through App\Support\ToolCatalog.
 *
 * - name/description/icon: home page card
 * - runs: where input is processed, "browser" or "server". Must be true.
 * - updated: bump when the tool or its text changes (sitemap lastmod)
 * - question/answer: the definition answer engines quote; keep it self-contained
 * - example + api: ToolGuideTest posts api.body and expects example.output
 *
 * `Backticks` render as <code>. Everything else is escaped.
 */

return [
    'csv' => [
        'name' => 'CSV Converter',
        'description' => 'Convert CSV to JSON, SQL INSERT statements, or PHP arrays',
        'icon' => 'table',
        'runs' => 'server',
        'updated' => '2026-12-12',
        'question' => 'What is the CSV Converter?',
        'answer' => 'The CSV Converter turns comma-, semicolon-, tab- or pipe-separated data into JSON, SQL `INSERT` statements or a PHP array. The first row can be used as field names, and quoted fields may contain delimiters, quotes and line breaks.',
        'steps' => [
            'Paste your CSV data.',
            'Choose JSON, SQL INSERT or PHP array as the output format, and set the delimiter.',
            'Say whether the first row holds column names. For SQL, enter the table name.',
            'Convert, then copy the result.',
        ],
        'example' => [
            'input' => "id,name\n1,\"Smith, John\"",
            'output' => "[\n    {\n        \"id\": \"1\",\n        \"name\": \"Smith, John\"\n    }\n]",
        ],
        'api' => [
            'path' => '/api/v1/csv/convert',
            'body' => ['csv' => "id,name\n1,\"Smith, John\"", 'format' => 'json'],
        ],
        'faq' => [
            ['Why are numbers quoted in the JSON output?', 'CSV has no data types, so every value is converted to a JSON string. This keeps values such as `007` or long IDs intact. Convert fields to numbers in your own code where you need them.'],
            ['How do I include a comma inside a CSV field?', 'Wrap the field in double quotes: `"Smith, John"`. To include a double quote inside a quoted field, write it twice: `"a ""quoted"" word"`. These are the RFC 4180 rules.'],
            ['Can I run the generated SQL directly?', 'The statements use backtick-quoted identifiers and backslash escapes, which is MySQL and MariaDB syntax. Empty fields become `NULL`. Review the output before running it, especially if the CSV came from someone else.'],
        ],
        'related' => ['json', 'yaml', 'sql'],
    ],

    'yaml' => [
        'name' => 'YAML/JSON Converter',
        'description' => 'Convert between YAML and JSON formats bidirectionally',
        'icon' => 'code',
        'runs' => 'server',
        'updated' => '2026-12-12',
        'question' => 'What is the YAML/JSON Converter?',
        'answer' => 'The YAML/JSON Converter translates YAML to JSON and JSON to YAML, and reports a syntax error when the input is invalid. It is useful for configuration files such as Docker Compose, GitHub Actions and OpenAPI documents.',
        'steps' => [
            'Choose the direction: YAML to JSON or JSON to YAML.',
            'Paste your input.',
            'Convert, then copy the result.',
        ],
        'example' => [
            'input' => "app:\n  name: demo\n  ports:\n    - 80\n    - 443",
            'output' => "{\n    \"app\": {\n        \"name\": \"demo\",\n        \"ports\": [\n            80,\n            443\n        ]\n    }\n}",
        ],
        'api' => [
            'path' => '/api/v1/yaml/convert',
            'body' => ['input' => "app:\n  name: demo\n  ports:\n    - 80\n    - 443", 'direction' => 'yaml-to-json'],
        ],
        'faq' => [
            ['Are YAML comments kept when converting to JSON?', 'No. JSON has no comment syntax, so comments are dropped. Converting back to YAML does not restore them.'],
            ['Why does my YAML fail to parse?', 'The most common causes are tabs used for indentation (YAML only allows spaces), inconsistent indentation, and unquoted values containing a colon followed by a space.'],
            ['What is the difference between YAML and JSON?', 'Both describe the same kinds of data: maps, lists and scalars. JSON uses braces and quotes and is strict, which suits data exchange. YAML uses indentation and allows comments, which suits files edited by people.'],
        ],
        'related' => ['json', 'csv', 'json-to-typescript'],
    ],

    'json' => [
        'name' => 'JSON Formatter & Validator',
        'description' => 'Format, minify, validate, and repair JSON data',
        'icon' => 'json',
        'runs' => 'server',
        'updated' => '2026-12-24',
        'question' => 'What does the JSON Formatter do?',
        'answer' => 'The JSON Formatter pretty-prints, minifies, validates and sorts JSON, and shows it as an interactive tree whose paths and values can be copied. It can also repair JSON that is invalid only because of trailing commas.',
        'steps' => [
            'Paste your JSON.',
            'Choose an action: format, minify, validate, sort keys, repair or tree view.',
            'Copy the result, or copy single paths and values from the tree.',
        ],
        'example' => [
            'input' => '{"id":1,"tags":["a","b"]}',
            'output' => "{\n    \"id\": 1,\n    \"tags\": [\n        \"a\",\n        \"b\"\n    ]\n}",
        ],
        'api' => [
            'path' => '/api/v1/json/format',
            'body' => ['json' => '{"id":1,"tags":["a","b"]}', 'mode' => 'format'],
        ],
        'table' => [
            'title' => 'Common JSON errors',
            'head' => ['Mistake', 'Invalid', 'Valid'],
            'rows' => [
                ['Trailing comma', '`[1, 2,]`', '`[1, 2]`'],
                ['Single quotes', "`{'a': 1}`", '`{"a": 1}`'],
                ['Unquoted key', '`{a: 1}`', '`{"a": 1}`'],
                ['Comment', '`{"a": 1} // note`', '`{"a": 1}`'],
                ['Not a JSON value', '`{"a": undefined}`', '`{"a": null}`'],
            ],
        ],
        'faq' => [
            ['Which errors can the repair option fix?', 'Repair removes trailing commas before `]` and `}`. Other problems, such as single quotes, comments or unquoted keys, are reported as errors and need to be fixed by hand.'],
            ['Does JSON allow comments or trailing commas?', 'No. The JSON standard (RFC 8259) allows neither. Formats such as JSONC and JSON5 add them, but a standard JSON parser rejects those files.'],
            ['Does sorting keys change the meaning of my JSON?', 'No. JSON objects are unordered, so key order carries no meaning. Sorting makes two documents easier to compare. Array order does matter and is left unchanged.'],
        ],
        'related' => ['json-to-typescript', 'yaml', 'diff'],
    ],

    'json-to-typescript' => [
        'name' => 'JSON to TypeScript',
        'description' => 'Generate TypeScript interfaces or types from JSON',
        'icon' => 'typescript',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What does JSON to TypeScript do?',
        'answer' => 'JSON to TypeScript generates TypeScript interfaces or type aliases from a JSON sample. Nested objects become named types, and objects in an array are merged: a key missing from some items becomes optional (`?`), and a key with several value types becomes a union.',
        'steps' => [
            'Paste a JSON sample, such as an API response.',
            'Set the name of the root type and choose `interface` or `type`.',
            'Copy the generated TypeScript.',
        ],
        'example' => [
            'input' => '{"users":[{"id":1,"email":"a@b.co"},{"id":"x2"}]}',
            'output' => "export interface Root {\n  users: User[];\n}\n\nexport interface User {\n  id: number | string;\n  email?: string;\n}",
        ],
        'faq' => [
            ['Should I use an interface or a type?', 'For plain object shapes they are interchangeable. Interfaces can be extended and merged by redeclaring them; type aliases can also name unions, tuples and primitives. Follow whichever your codebase already uses.'],
            ['Do the generated types validate data at runtime?', 'No. TypeScript types are erased at compile time. To check untrusted data at runtime, use a schema validator such as Zod or Ajv.'],
            ['Why is a field typed as `null` or `unknown[]`?', 'The sample contained only `null` or only an empty array for that field, so its real type cannot be inferred. Use a sample where the field is filled in, or edit the type by hand.'],
        ],
        'related' => ['json', 'yaml', 'text-case'],
    ],

    'markdown' => [
        'name' => 'Markdown Preview',
        'description' => 'Preview Markdown as HTML with export option',
        'icon' => 'document',
        'runs' => 'server',
        'updated' => '2026-12-12',
        'question' => 'What is the Markdown Preview?',
        'answer' => 'The Markdown Preview renders Markdown as HTML while you type and exports the result as an HTML file. It supports GitHub Flavored Markdown, including tables, task lists, strikethrough and automatic links.',
        'steps' => [
            'Type or paste Markdown into the editor.',
            'Check the rendered preview next to it.',
            'Copy the HTML or export it as a complete page.',
        ],
        'example' => [
            'input' => "# Title\n\n- [x] Done\n- ~~Old~~",
            'output' => "<h1>Title</h1>\n<ul>\n<li><input checked=\"\" disabled=\"\" type=\"checkbox\"> Done</li>\n<li><del>Old</del></li>\n</ul>\n",
        ],
        'api' => [
            'path' => '/api/v1/markdown/convert',
            'body' => ['markdown' => "# Title\n\n- [x] Done\n- ~~Old~~"],
        ],
        'faq' => [
            ['Can I use raw HTML in my Markdown?', 'No. Raw HTML tags are stripped and unsafe links such as `javascript:` URLs are removed, so the output is safe to preview.'],
            ['What is GitHub Flavored Markdown?', 'GitHub Flavored Markdown (GFM) is the CommonMark specification plus tables, task lists, strikethrough and automatic links. It is the dialect GitHub uses in README files and issues.'],
            ['Why is my line break ignored?', 'A single newline inside a paragraph is treated as a space. End the line with two spaces or a backslash to force a break, or leave an empty line to start a new paragraph.'],
        ],
        'related' => ['html-entity', 'code-editor', 'diff'],
    ],

    'sql' => [
        'name' => 'SQL Formatter',
        'description' => 'Format, beautify, or compress SQL queries',
        'icon' => 'database',
        'runs' => 'server',
        'updated' => '2026-12-12',
        'question' => 'What is the SQL Formatter?',
        'answer' => 'The SQL Formatter puts each clause of a query on its own line with consistent indentation, or compresses a query to a single line. It does not execute, validate or optimize the query.',
        'steps' => [
            'Paste your SQL query.',
            'Choose Format to indent it or Compress to put it on one line.',
            'Copy the result.',
        ],
        'example' => [
            'input' => 'select id, name from users where active = 1 order by name',
            'output' => "select\n  id,\n  name\nfrom\n  users\nwhere\n  active = 1\norder by\n  name",
        ],
        'api' => [
            'path' => '/api/v1/sql/format',
            'body' => ['sql' => 'select id, name from users where active = 1 order by name', 'mode' => 'format'],
        ],
        'faq' => [
            ['Which SQL dialects are supported?', 'The formatter works on tokens rather than a specific grammar, so standard SQL and most MySQL, MariaDB, PostgreSQL and SQLite queries format well. Unusual vendor-specific syntax may be indented less neatly.'],
            ['Does formatting change how a query runs?', 'No. Databases ignore whitespace between tokens, so a formatted query returns the same results with the same performance.'],
            ['Does the formatter find syntax errors?', 'No. It formats whatever it is given. Run the query, or `EXPLAIN` it, on your database to check the syntax.'],
        ],
        'related' => ['csv', 'json', 'diff'],
    ],

    'base64' => [
        'name' => 'Base64 Encoder',
        'description' => 'Encode/decode text and files to/from Base64',
        'icon' => 'lock',
        'runs' => 'server',
        'updated' => '2026-12-24',
        'question' => 'What is Base64?',
        'answer' => 'Base64 is an encoding that represents binary data with 64 printable ASCII characters, so it can travel through text-only channels such as JSON, email and data URLs. This tool encodes and decodes text, and converts files up to 5 MB into Base64 data URLs.',
        'steps' => [
            'Choose Text or File Upload.',
            'Enter the text, or select a file of up to 5 MB.',
            'Encode or decode, then copy the result.',
        ],
        'example' => ['input' => 'Hello, World!', 'output' => 'SGVsbG8sIFdvcmxkIQ=='],
        'api' => [
            'path' => '/api/v1/base64/encode',
            'body' => ['input' => 'Hello, World!'],
        ],
        'faq' => [
            ['Is Base64 encryption?', 'No. Anyone can decode Base64 without a key. Never use it to protect passwords, tokens or personal data.'],
            ['How much larger does Base64 make data?', 'About 33%. Every 3 bytes of input become 4 characters of output, plus up to two `=` padding characters.'],
            ['What is the difference between Base64 and Base64URL?', 'Base64URL replaces `+` with `-` and `/` with `_`, and usually drops the `=` padding, so the result is safe in URLs and file names. JSON Web Tokens use Base64URL. This tool uses standard Base64.'],
        ],
        'related' => ['url', 'jwt', 'hash'],
    ],

    'uuid' => [
        'name' => 'UUID Generator',
        'description' => 'Generate, validate, and format UUIDs (v4)',
        'icon' => 'fingerprint',
        'runs' => 'server',
        'updated' => '2026-12-12',
        'question' => 'What is a UUID?',
        'answer' => 'A UUID (universally unique identifier) is a 128-bit value written as 32 hexadecimal digits in five groups, such as `f47ac10b-58cc-4372-a567-0e02b2c3d479`. This tool generates up to 100 random version 4 UUIDs at once and validates UUIDs of versions 1 to 8.',
        'steps' => [
            'Choose how many UUIDs you need, from 1 to 100.',
            'Pick a format: lowercase, uppercase, no hyphens, braces or URN.',
            'Generate and copy them, or paste a UUID to validate it and see its version.',
        ],
        'table' => [
            'title' => 'UUID versions compared',
            'head' => ['Version', 'Built from', 'Typical use'],
            'rows' => [
                ['v1', 'Timestamp and node (often MAC) address', 'Legacy systems; can reveal where and when it was created'],
                ['v4', '122 random bits', 'General-purpose identifiers'],
                ['v5', 'SHA-1 hash of a namespace and a name', 'The same input must always give the same ID'],
                ['v7', 'Unix timestamp in milliseconds plus random bits', 'Database primary keys, because values sort by creation time'],
            ],
        ],
        'api' => [
            'path' => '/api/v1/uuid/generate',
            'body' => ['count' => 5],
        ],
        'faq' => [
            ['Can two version 4 UUIDs collide?', 'In theory yes, in practice no. A v4 UUID has 122 random bits, so you would need to generate about 2.7 quintillion of them to reach a 50% chance of one collision.'],
            ['Are UUIDs safe to use as secret tokens?', 'Treat UUIDs as identifiers, not secrets. The UUID standard, RFC 9562, warns against relying on them being hard to guess. Use a dedicated random token for sessions and password resets.'],
            ['Should I use UUID v4 or v7 for a primary key?', 'v7 is usually the better choice for database keys. Its values increase over time, so new rows land at the end of the index, while random v4 values scatter across it.'],
        ],
        'related' => ['password', 'hash', 'timestamp'],
    ],

    'hash' => [
        'name' => 'Hash Generator',
        'description' => 'Generate MD5, SHA-1, SHA-256, SHA-512 hashes',
        'icon' => 'hash',
        'runs' => 'server',
        'updated' => '2026-12-12',
        'question' => 'What is a hash?',
        'answer' => 'A hash is a fixed-length fingerprint computed from data of any size: the same input always gives the same hash, and the input cannot be read back from it. This tool computes MD5, SHA-1, SHA-256, SHA-384 and SHA-512 hashes of text and checks whether a text matches a given hash.',
        'steps' => [
            'Enter the text to hash. Spaces and line breaks count.',
            'Copy the hash for the algorithm you need.',
            'To verify, enter the text and an existing hash; the algorithm is detected automatically.',
        ],
        'example' => [
            'input' => 'hello',
            'output' => '2cf24dba5fb0a30e26e83b2ac5b9e29e1b161e5c1fa7425e73043362938b9824',
        ],
        'api' => [
            'path' => '/api/v1/hash/generate',
            'body' => ['input' => 'hello', 'algorithm' => 'sha256'],
        ],
        'table' => [
            'title' => 'Hash algorithms compared',
            'head' => ['Algorithm', 'Length', 'Status'],
            'rows' => [
                ['MD5', '128 bits, 32 hex characters', 'Broken. Only for checksums against accidental corruption'],
                ['SHA-1', '160 bits, 40 hex characters', 'Broken. Do not use for signatures or certificates'],
                ['SHA-256', '256 bits, 64 hex characters', 'Secure. The usual default'],
                ['SHA-384', '384 bits, 96 hex characters', 'Secure'],
                ['SHA-512', '512 bits, 128 hex characters', 'Secure'],
            ],
        ],
        'faq' => [
            ['Can a hash be decrypted?', 'No. Hashing is one-way. Sites that claim to decrypt hashes look them up in tables of common inputs, which works for weak passwords but not for long random ones.'],
            ['Which hash should I use to store passwords?', 'None of these. They are designed to be fast, which helps attackers guess. Use a slow password hash such as Argon2id, scrypt or bcrypt.'],
            ['Why does my hash differ from the one on the command line?', 'Usually because of a trailing newline. `echo hello | sha256sum` hashes `hello` plus a newline; use `printf hello | sha256sum` to hash only the text.'],
        ],
        'related' => ['password', 'base64', 'uuid'],
    ],

    'url' => [
        'name' => 'URL Encoder',
        'description' => 'Encode/decode URLs and parse URL components',
        'icon' => 'link',
        'runs' => 'server',
        'updated' => '2026-12-24',
        'question' => 'What is URL encoding?',
        'answer' => 'URL encoding, or percent-encoding, replaces characters that are not allowed in a URL with `%` and their byte value in hexadecimal, so a space becomes `%20`. This tool encodes and decodes text and splits a URL into scheme, host, port, path, query parameters and fragment.',
        'steps' => [
            'Enter the text to encode or decode.',
            'Choose Component encoding for a parameter value; spaces become `%20`. Full URL encoding writes spaces as `+`.',
            'To inspect a URL, paste it into the parser.',
        ],
        'example' => ['input' => 'name=José & co', 'output' => 'name%3DJos%C3%A9%20%26%20co'],
        'api' => [
            'path' => '/api/v1/url/encode',
            'body' => ['input' => 'name=José & co', 'mode' => 'component'],
        ],
        'table' => [
            'title' => 'Common percent-encoded characters',
            'head' => ['Character', 'Encoded', 'Meaning in a URL'],
            'rows' => [
                ['space', '`%20`', 'Not allowed'],
                ['`&`', '`%26`', 'Separates query parameters'],
                ['`=`', '`%3D`', 'Separates a parameter name from its value'],
                ['`?`', '`%3F`', 'Starts the query string'],
                ['`#`', '`%23`', 'Starts the fragment'],
                ['`/`', '`%2F`', 'Separates path segments'],
                ['`+`', '`%2B`', 'Means a space in form-encoded queries'],
                ['`%`', '`%25`', 'Starts an encoded character'],
            ],
        ],
        'faq' => [
            ['Should a space be encoded as `%20` or `+`?', '`%20` works everywhere in a URL. `+` means a space only in form-encoded query strings (`application/x-www-form-urlencoded`). The decoder here leaves `+` unchanged.'],
            ['Should I encode a whole URL?', 'No. Encode each parameter value separately and then build the URL. Encoding a complete URL also encodes `:`, `/` and `?`, so it stops working as a link.'],
            ['What is the JavaScript equivalent?', 'Component mode is close to `encodeURIComponent()`, which additionally leaves `!`, `\'`, `(`, `)` and `*` unencoded.'],
        ],
        'related' => ['base64', 'html-entity', 'slug-generator'],
    ],

    'code-editor' => [
        'name' => 'Code Editor',
        'description' => 'Write HTML, CSS, JS with live preview',
        'icon' => 'editor',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Online Code Editor?',
        'answer' => 'The Online Code Editor is a browser playground for HTML, CSS and JavaScript with a live preview, a console and support for several files. It uses Monaco, the editor component behind VS Code, and can download the project as a ZIP file.',
        'steps' => [
            'Edit the HTML, CSS and JavaScript files.',
            'Check the live preview and the console.',
            'Download the files when you are done.',
        ],
        'faq' => [
            ['Is my code saved?', 'No. The code stays in the open tab and is lost when you close or reload it, so download the files you want to keep.'],
            ['Do I need an account?', 'No. The editor opens ready to use, with no signup.'],
        ],
        'related' => ['markdown', 'regex', 'color-picker'],
    ],

    'regex' => [
        'name' => 'Regex Tester',
        'description' => 'Test and debug regular expressions with live matching',
        'icon' => 'regex',
        'runs' => 'browser',
        'updated' => '2026-12-24',
        'question' => 'What is the Regex Tester?',
        'answer' => 'The Regex Tester runs a regular expression against your text as you type, highlights every match and lists its position and capture groups. It uses the JavaScript regex engine of your browser and supports the `g`, `i`, `m`, `s` and `u` flags.',
        'steps' => [
            'Enter a pattern without surrounding slashes.',
            'Turn on the flags you need.',
            'Enter test text and check the highlighted matches and capture groups.',
        ],
        'example' => [
            'input' => "Pattern: (\\d{4})-(\\d{2})\nText: Released 2026-12",
            'output' => "Match: 2026-12 (index 9)\nGroup 1: 2026\nGroup 2: 12",
        ],
        'table' => [
            'title' => 'Regex cheat sheet',
            'head' => ['Token', 'Matches'],
            'rows' => [
                ['`.`', 'Any character except a line break (any character with the `s` flag)'],
                ['`\d` `\w` `\s`', 'A digit; a letter, digit or underscore; whitespace'],
                ['`^` `$`', 'Start and end of the text (of each line with the `m` flag)'],
                ['`*` `+` `?`', 'Zero or more; one or more; zero or one'],
                ['`{2,4}`', 'Between two and four repetitions'],
                ['`*?` `+?`', 'The same, but matching as little as possible (lazy)'],
                ['`(abc)` `(?:abc)`', 'Capturing group; non-capturing group'],
                ['`(?=abc)` `(?!abc)`', 'Followed by abc; not followed by abc'],
                ['`\b`', 'Word boundary'],
            ],
        ],
        'faq' => [
            ['Will my pattern work in PHP, Python or Go?', 'Basic syntax is the same, but details differ. Named groups are `(?<name>)` in JavaScript and `(?P<name>)` in Python, and Go has no lookaheads or backreferences. Test in the target language before relying on a pattern.'],
            ['Why does my regex match too much?', 'Quantifiers are greedy: `<.*>` on `<a><b>` matches the whole text. Add `?` to make them lazy (`<.*?>`), or exclude the end character (`<[^>]*>`).'],
            ['Why does a regex freeze the page?', 'Nested quantifiers such as `(a+)+$` can need exponential time on text that almost matches. This is called catastrophic backtracking. Rewrite the pattern so that each character can be matched in only one way.'],
        ],
        'related' => ['diff', 'sort-lines', 'text-case'],
    ],

    'base-converter' => [
        'name' => 'Base Converter',
        'description' => 'Convert between binary, octal, decimal, and hex',
        'icon' => 'calculator',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Base Converter?',
        'answer' => 'The Base Converter translates whole numbers between binary (base 2), octal (base 8), decimal (base 10) and hexadecimal (base 16). Type in any field and the others update immediately.',
        'steps' => [
            'Type a number into the field for its base, without a `0x` or `0b` prefix.',
            'Read the other three fields.',
            'Copy the value you need.',
        ],
        'table' => [
            'title' => 'Common values in each base',
            'head' => ['Decimal', 'Binary', 'Octal', 'Hexadecimal'],
            'rows' => [
                ['8', '`1000`', '`10`', '`8`'],
                ['10', '`1010`', '`12`', '`A`'],
                ['15', '`1111`', '`17`', '`F`'],
                ['16', '`10000`', '`20`', '`10`'],
                ['64', '`1000000`', '`100`', '`40`'],
                ['255', '`11111111`', '`377`', '`FF`'],
                ['1024', '`10000000000`', '`2000`', '`400`'],
            ],
        ],
        'faq' => [
            ['How do I convert binary to hexadecimal by hand?', 'Split the binary number into groups of four bits from the right and replace each group with one hex digit. `1111 1010` becomes `FA`.'],
            ['What is the largest number it converts exactly?', '9,007,199,254,740,991 (2^53 − 1), the largest integer JavaScript numbers represent safely. Larger values may be rounded.'],
            ['Does it support negative numbers or fractions?', 'No. It accepts non-negative whole numbers only.'],
        ],
        'related' => ['chmod', 'subnet', 'color-picker'],
    ],

    'chmod' => [
        'name' => 'Chmod Calculator',
        'description' => 'Convert Unix file permissions between octal and symbolic',
        'icon' => 'shield',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Chmod Calculator?',
        'answer' => 'The Chmod Calculator converts Unix file permissions between octal (`755`), symbolic (`rwxr-xr-x`) and checkboxes, and gives you the matching `chmod` command. Each octal digit is the sum of read (4), write (2) and execute (1), in the order owner, group, others.',
        'steps' => [
            'Tick the permissions for owner, group and others, or type an octal or symbolic value.',
            'Add setuid, setgid or the sticky bit if you need them.',
            'Copy the `chmod` command.',
        ],
        'table' => [
            'title' => 'Common chmod values',
            'head' => ['Octal', 'Symbolic', 'Typical use'],
            'rows' => [
                ['`600`', '`rw-------`', 'Private files such as SSH keys'],
                ['`644`', '`rw-r--r--`', 'Regular files: the owner edits, everyone reads'],
                ['`700`', '`rwx------`', 'Private directories such as `~/.ssh`'],
                ['`755`', '`rwxr-xr-x`', 'Programs and public directories'],
                ['`775`', '`rwxrwxr-x`', 'Directories shared with a group'],
                ['`777`', '`rwxrwxrwx`', 'Everyone can do everything. Avoid'],
                ['`1777`', '`rwxrwxrwt`', 'Shared temporary directories such as `/tmp`'],
            ],
        ],
        'faq' => [
            ['What does chmod 755 mean?', 'The owner can read, write and execute (7 = 4 + 2 + 1), while the group and everyone else can read and execute (5 = 4 + 1) but not write.'],
            ['Why should I avoid chmod 777?', 'It lets every user and process on the system change the file. If a web server runs into a permission problem, fix the owner or group instead.'],
            ['What does execute mean on a directory?', 'It allows entering the directory and accessing the files in it by name. Without it, read permission only lets you list names.'],
        ],
        'related' => ['base-converter', 'cron', 'subnet'],
    ],

    'subnet' => [
        'name' => 'Subnet Calculator',
        'description' => 'Calculate IPv4 network range, mask, and hosts from CIDR',
        'icon' => 'network',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Subnet Calculator?',
        'answer' => 'The Subnet Calculator takes an IPv4 address in CIDR notation, such as `192.168.1.10/24`, and returns the network and broadcast addresses, subnet and wildcard masks, usable host range and number of hosts. The number after the slash is how many of the 32 bits identify the network.',
        'steps' => [
            'Enter an IPv4 address with a prefix, such as `10.0.0.5/22`, or with a mask, such as `10.0.0.5 255.255.252.0`.',
            'Read the network range, masks and host count.',
            'Copy the values you need.',
        ],
        'example' => [
            'input' => '192.168.1.10/26',
            'output' => "Network:   192.168.1.0/26\nMask:      255.255.255.192\nHosts:     192.168.1.1 - 192.168.1.62 (62)\nBroadcast: 192.168.1.63",
        ],
        'table' => [
            'title' => 'CIDR cheat sheet',
            'head' => ['Prefix', 'Subnet mask', 'Addresses', 'Usable hosts'],
            'rows' => [
                ['/8', '`255.0.0.0`', '16,777,216', '16,777,214'],
                ['/16', '`255.255.0.0`', '65,536', '65,534'],
                ['/20', '`255.255.240.0`', '4,096', '4,094'],
                ['/22', '`255.255.252.0`', '1,024', '1,022'],
                ['/24', '`255.255.255.0`', '256', '254'],
                ['/26', '`255.255.255.192`', '64', '62'],
                ['/28', '`255.255.255.240`', '16', '14'],
                ['/30', '`255.255.255.252`', '4', '2'],
                ['/31', '`255.255.255.254`', '2', '2 (point-to-point links)'],
                ['/32', '`255.255.255.255`', '1', '1 (a single host)'],
            ],
        ],
        'faq' => [
            ['Why are there two fewer usable hosts than addresses?', 'The first address names the network and the last one is the broadcast address. The exceptions are /31, where RFC 3021 allows both addresses on point-to-point links, and /32, which is a single host.'],
            ['Which IPv4 ranges are private?', 'RFC 1918 reserves `10.0.0.0/8`, `172.16.0.0/12` and `192.168.0.0/16` for private networks. They are not routed on the public internet.'],
            ['How many hosts can I use in an AWS subnet?', 'AWS reserves five addresses in every subnet rather than two, so a /24 gives you 251 usable addresses. Other cloud providers have similar rules.'],
        ],
        'related' => ['base-converter', 'http-status', 'chmod'],
    ],

    'http-status' => [
        'name' => 'HTTP Status Codes',
        'description' => 'Look up what each HTTP status code means and when to use it',
        'icon' => 'server',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is an HTTP status code?',
        'answer' => 'An HTTP status code is a three-digit number a server returns to say how a request went. The first digit gives the class: 1xx informational, 2xx success, 3xx redirection, 4xx client error and 5xx server error. This page is a searchable reference of the codes in common use.',
        'steps' => [
            'Type a code, such as `404`, or a word, such as `redirect`.',
            'Filter by class if you want to browse.',
        ],
        'table' => [
            'title' => 'Status codes that are often confused',
            'head' => ['Codes', 'Difference'],
            'rows' => [
                ['401 vs 403', '401: not authenticated, so logging in may help. 403: the server refuses, even if it knows who you are.'],
                ['301 vs 302', '301: moved permanently, so clients and search engines update the URL. 302: temporary, keep using the old URL.'],
                ['301 vs 308', 'Both are permanent. A 308 guarantees that the method and body are kept; after a 301 clients may turn a POST into a GET.'],
                ['404 vs 410', '404: not found, and nothing is said about the future. 410: removed deliberately and probably for good.'],
                ['400 vs 422', '400: the request is malformed. 422: it is well-formed, but its content fails validation.'],
                ['502 vs 504', '502: the upstream server gave an invalid response. 504: it did not answer in time.'],
            ],
        ],
        'faq' => [
            ['What is the difference between 401 and 403?', '401 Unauthorized means the request has no valid credentials; the client should authenticate and try again. 403 Forbidden means the server understood the request but refuses it, and repeating it with the same credentials will not help.'],
            ['Which status code should an API return for validation errors?', '422 Unprocessable Content is a common choice for well-formed requests that fail validation, and 400 Bad Request for malformed ones. Using 400 for both is also valid; be consistent.'],
            ['Which redirect should I use when a page moves permanently?', 'Use 301 for ordinary pages. Use 308 when the URL also receives POST or other non-GET requests, because it keeps the method and body.'],
        ],
        'related' => ['url', 'jwt', 'subnet'],
    ],

    'slug-generator' => [
        'name' => 'Slug Generator',
        'description' => 'Convert text to URL-friendly slugs',
        'icon' => 'slug',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is a URL slug?',
        'answer' => 'A slug is the readable part of a URL that identifies a page, such as `my-first-post` in `example.com/blog/my-first-post`. This tool turns a title into a slug by removing punctuation, replacing accented letters and joining the words with a separator.',
        'steps' => [
            'Enter a title or any text.',
            'Choose the separator and letter case, and optionally a maximum length.',
            'Copy the slug.',
        ],
        'example' => ['input' => 'Les écoles françaises sont géniales', 'output' => 'les-ecoles-francaises-sont-geniales'],
        'faq' => [
            ['Should I use hyphens or underscores in URLs?', 'Hyphens. Google recommends them over underscores in its URL guidelines because they separate words more clearly.'],
            ['How long should a slug be?', 'There is no fixed limit. A few meaningful words are usually enough to say what the page is about and stay readable when shared.'],
            ['Does it support non-Latin scripts?', 'No. Accented Latin letters are converted to plain ones, but characters from scripts such as Arabic or Chinese are removed.'],
        ],
        'related' => ['text-case', 'url', 'sort-lines'],
    ],

    'color-picker' => [
        'name' => 'Color Picker',
        'description' => 'Pick colors and convert between HEX, RGB, HSL, CMYK',
        'icon' => 'color',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Color Picker?',
        'answer' => 'The Color Picker converts colors between HEX, RGB, HSL and CMYK and generates complementary, triadic and analogous colors, shades and tints. Change a value in any format and the others update.',
        'steps' => [
            'Pick a color or type a HEX, RGB, HSL or CMYK value.',
            'Copy the value in the format you need.',
            'Use the generated palettes to find matching colors.',
        ],
        'example' => [
            'input' => '#6366f1',
            'output' => "rgb(99, 102, 241)\nhsl(239, 84%, 67%)\ncmyk(59%, 58%, 0%, 5%)",
        ],
        'table' => [
            'title' => 'Color formats compared',
            'head' => ['Format', 'Describes a color by', 'Best for'],
            'rows' => [
                ['HEX', 'Red, green and blue as hexadecimal pairs', 'CSS and design tools'],
                ['RGB', 'Red, green and blue from 0 to 255', 'Screens and image processing'],
                ['HSL', 'Hue in degrees, saturation and lightness in percent', 'Adjusting colors by hand, such as making one lighter'],
                ['CMYK', 'Cyan, magenta, yellow and black ink in percent', 'Print'],
            ],
        ],
        'faq' => [
            ['How do I convert HEX to RGB?', 'Split the six digits into three pairs and convert each from hexadecimal to decimal. `#6366f1` is `63`, `66`, `f1`, which gives `rgb(99, 102, 241)`.'],
            ['Are the CMYK values accurate for print?', 'They are an approximation. Real print colors depend on the paper, ink and color profile, so use your printer\'s ICC profile for final artwork.'],
            ['What is a complementary color?', 'The color on the opposite side of the color wheel, 180 degrees away in hue. Placed side by side, the two contrast strongly.'],
        ],
        'related' => ['code-editor', 'base-converter', 'qr-code'],
    ],

    'qr-code' => [
        'name' => 'QR Code Generator',
        'description' => 'Generate QR codes for URLs, text, and more',
        'icon' => 'qrcode',
        'runs' => 'browser',
        'updated' => '2026-12-24',
        'question' => 'What is the QR Code Generator?',
        'answer' => 'The QR Code Generator creates static QR codes for links, text, email addresses, phone numbers, SMS messages and Wi-Fi logins. You can set the size, colors and error correction level and download the code as PNG or SVG.',
        'steps' => [
            'Enter the content or start from a template such as URL or Wi-Fi.',
            'Adjust the size, colors and error correction level.',
            'Download the PNG or SVG, and scan it once before you print it.',
        ],
        'table' => [
            'title' => 'QR error correction levels',
            'head' => ['Level', 'Recoverable damage', 'Use it for'],
            'rows' => [
                ['L', 'About 7%', 'Clean screens and the smallest code'],
                ['M', 'About 15%', 'Most uses; the default here'],
                ['Q', 'About 25%', 'Print that may get scuffed'],
                ['H', 'About 30%', 'Codes with a logo on top, or rough surfaces'],
            ],
        ],
        'faq' => [
            ['Do these QR codes expire?', 'No. They are static: the content is stored in the code itself, with no redirect through our site, so they work for as long as the link behind them does.'],
            ['Can I change a QR code after printing it?', 'No. A static code cannot be edited. If the destination may change, encode a URL you control and redirect it.'],
            ['What is the QR code format for Wi-Fi?', '`WIFI:T:WPA;S:NetworkName;P:YourPassword;;`, where `T` is the security type, `S` the network name and `P` the password. Anyone who scans it can read the password.'],
        ],
        'related' => ['url', 'color-picker', 'base64'],
    ],

    'html-entity' => [
        'name' => 'HTML Entity Encoder',
        'description' => 'Encode/decode HTML entities and special characters',
        'icon' => 'html-entity',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is an HTML entity?',
        'answer' => 'An HTML entity is a code that stands for a character in HTML, such as `&lt;` for `<`. Entities let you show characters that HTML would otherwise treat as markup. This tool converts text to named, decimal or hexadecimal entities and back.',
        'steps' => [
            'Enter text to encode, or entities to decode.',
            'Choose named, numeric or hex entities.',
            'Press Encode or Decode and copy the result.',
        ],
        'example' => ['input' => '<b>Fish & Chips</b>', 'output' => '&lt;b&gt;Fish &amp; Chips&lt;/b&gt;'],
        'table' => [
            'title' => 'Characters to escape in HTML',
            'head' => ['Character', 'Named', 'Decimal', 'When to escape'],
            'rows' => [
                ['`&`', '`&amp;`', '`&#38;`', 'In text and attributes'],
                ['`<`', '`&lt;`', '`&#60;`', 'In text'],
                ['`>`', '`&gt;`', '`&#62;`', 'In text, by convention'],
                ['`"`', '`&quot;`', '`&#34;`', 'In double-quoted attributes'],
                ["`'`", '`&apos;`', '`&#39;`', 'In single-quoted attributes'],
            ],
        ],
        'faq' => [
            ['Does encoding entities prevent XSS?', 'It does for text placed between HTML tags and in quoted attributes. It is not enough inside `<script>`, inline event handlers or URLs, which need their own escaping. Use your framework\'s automatic escaping where you can.'],
            ['Do I need entities for accented letters?', 'No. On a UTF-8 page you can write é, ü or 漢 directly. Only the characters with a meaning in HTML need escaping.'],
            ['What is the difference between `&nbsp;` and a space?', '`&nbsp;` is a non-breaking space: the browser does not wrap the line there and does not collapse several of them into one.'],
        ],
        'related' => ['url', 'markdown', 'base64'],
    ],

    'text-case' => [
        'name' => 'Text Case Converter',
        'description' => 'Convert text to camelCase, snake_case, and more',
        'icon' => 'text-case',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Text Case Converter?',
        'answer' => 'The Text Case Converter rewrites text in 13 styles, including camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case and Sentence case. It recognizes words in existing identifiers, so `userProfileId` converts cleanly to `user_profile_id`.',
        'steps' => [
            'Enter text or an identifier.',
            'Choose the target case.',
            'Copy the result.',
        ],
        'table' => [
            'title' => 'Programming cases compared',
            'head' => ['Case', 'Example', 'Commonly used for'],
            'rows' => [
                ['camelCase', '`userProfileId`', 'JavaScript and Java variables'],
                ['PascalCase', '`UserProfileId`', 'Classes and React components'],
                ['snake_case', '`user_profile_id`', 'Python and Ruby variables, SQL columns'],
                ['kebab-case', '`user-profile-id`', 'CSS classes and URLs'],
                ['CONSTANT_CASE', '`USER_PROFILE_ID`', 'Constants and environment variables'],
            ],
        ],
        'faq' => [
            ['What is the difference between camelCase and PascalCase?', 'Only the first letter: camelCase starts lowercase (`userName`) and PascalCase starts uppercase (`UserName`).'],
            ['Can I convert several lines at once?', 'Letter-case styles such as UPPERCASE and Title Case keep your line breaks. The programming styles join all the text into a single identifier, so convert those one name at a time.'],
            ['Why is it called snake_case or kebab-case?', 'The names describe the look: underscores lie low like a snake, and hyphens run through the words like a skewer through a kebab.'],
        ],
        'related' => ['slug-generator', 'sort-lines', 'json-to-typescript'],
    ],

    'password' => [
        'name' => 'Password Generator',
        'description' => 'Generate secure random passwords',
        'icon' => 'key',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Password Generator?',
        'answer' => 'The Password Generator creates random passwords of 4 to 64 characters with the browser\'s cryptographic random number generator (`crypto.getRandomValues`). You choose which character types to include and can generate up to 50 passwords at once.',
        'steps' => [
            'Set the length and the character types.',
            'Generate a password, or a batch of them.',
            'Copy it into your password manager.',
        ],
        'table' => [
            'title' => 'Password strength by length',
            'head' => ['Length', 'All character types (88)', 'Letters and digits (62)'],
            'rows' => [
                ['8', '52 bits', '48 bits'],
                ['12', '78 bits', '71 bits'],
                ['16', '103 bits', '95 bits'],
                ['20', '129 bits', '119 bits'],
            ],
        ],
        'faq' => [
            ['Is it safe to generate a password in the browser?', 'The password is generated on your device and not sent to our server. It stays in the page\'s history list until you clear it or close the tab. If your password manager has a built-in generator, that avoids the extra copy step.'],
            ['How long should a password be?', 'Use at least 16 random characters for passwords kept in a password manager. Length adds more strength than extra symbols: each additional random character adds about six bits.'],
            ['What does excluding ambiguous characters do?', 'It leaves out `0`, `O`, `I`, `l` and `1`, which are easily confused when a password is read aloud or typed from paper.'],
        ],
        'related' => ['hash', 'uuid', 'base64'],
    ],

    'lorem' => [
        'name' => 'Lorem Ipsum Generator',
        'description' => 'Generate placeholder text for designs',
        'icon' => 'text',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is Lorem Ipsum?',
        'answer' => 'Lorem ipsum is placeholder text derived from scrambled Latin, used to show how a layout looks before the real text exists. This tool generates it by paragraph, sentence or word and counts the words and characters.',
        'steps' => [
            'Choose paragraphs, sentences or words, and how many.',
            'Decide whether the text should start with "Lorem ipsum dolor sit amet".',
            'Generate, then copy or download the text.',
        ],
        'faq' => [
            ['Where does Lorem Ipsum come from?', 'It is based on a passage of "De finibus bonorum et malorum", written by Cicero in 45 BC, with words altered and removed so that it no longer reads as normal Latin.'],
            ['Does Lorem Ipsum mean anything?', 'Not as it stands. "Lorem" is the tail end of "dolorem", a form of the Latin word for pain, cut in the middle.'],
            ['When should I avoid placeholder text?', 'When content drives the design, such as forms, error messages or product pages. Realistic text reveals problems that filler hides. Always remove placeholder text before publishing.'],
        ],
        'related' => ['text-case', 'markdown', 'code-editor'],
    ],

    'cron' => [
        'name' => 'Cron Parser',
        'description' => 'Parse and explain cron expressions',
        'icon' => 'clock',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is a cron expression?',
        'answer' => 'A cron expression is five fields that say when a scheduled job runs: minute, hour, day of month, month and day of week. This tool explains an expression in plain English, checks each field and lists the next five run times in your time zone.',
        'steps' => [
            'Enter a five-field cron expression, such as `0 9 * * 1-5`.',
            'Read the explanation and the breakdown of each field.',
            'Check the next run times before you add the job.',
        ],
        'example' => ['input' => '0 9 * * 1-5', 'output' => 'At 9:00 AM, Monday through Friday'],
        'table' => [
            'title' => 'Common cron expressions',
            'head' => ['Expression', 'Runs'],
            'rows' => [
                ['`*/5 * * * *`', 'Every 5 minutes'],
                ['`0 * * * *`', 'Every hour, on the hour'],
                ['`0 0 * * *`', 'Every day at midnight'],
                ['`0 9 * * 1-5`', 'At 9:00 on weekdays'],
                ['`0 0 * * 0`', 'Every Sunday at midnight'],
                ['`0 0 1 * *`', 'On the first day of every month at midnight'],
                ['`0 0 1 1 *`', 'Every January 1 at midnight'],
            ],
        ],
        'faq' => [
            ['What does `*/5` mean in cron?', 'Every fifth value of the field. `*/5` in the minute field runs at minutes 0, 5, 10 and so on.'],
            ['What happens when both day of month and day of week are set?', 'Standard cron runs the job when either one matches. `0 0 13 * 5` runs on the 13th of every month and also on every Friday, not only on Friday the 13th.'],
            ['Which time zone does cron use?', 'Normally the time zone of the server running it. Hosted schedulers often default to UTC instead. The run times shown here use your browser\'s time zone.'],
            ['Are six-field expressions, names or @daily supported?', 'No. The parser accepts the standard five fields with numbers. Seconds fields, names such as `MON` and shortcuts such as `@daily` are not supported.'],
        ],
        'related' => ['timestamp', 'chmod', 'regex'],
    ],

    'jwt' => [
        'name' => 'JWT Decoder',
        'description' => 'Decode and inspect JSON Web Tokens',
        'icon' => 'jwt',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is a JWT?',
        'answer' => 'A JWT (JSON Web Token) is a compact token, usually signed, made of three Base64URL parts separated by dots: header, payload and signature. This tool decodes the header and payload and shows whether the token has expired. It does not verify the signature.',
        'steps' => [
            'Paste a token.',
            'Read the decoded header, payload and registered claims.',
            'Check the expiration status.',
        ],
        'table' => [
            'title' => 'Registered JWT claims',
            'head' => ['Claim', 'Name', 'Meaning'],
            'rows' => [
                ['`iss`', 'Issuer', 'Who created the token'],
                ['`sub`', 'Subject', 'Who the token is about, usually a user ID'],
                ['`aud`', 'Audience', 'Which service should accept it'],
                ['`exp`', 'Expiration time', 'Reject the token from this Unix time on'],
                ['`nbf`', 'Not before', 'Reject the token before this Unix time'],
                ['`iat`', 'Issued at', 'When the token was created'],
                ['`jti`', 'JWT ID', 'Unique identifier, can be used to prevent replay'],
            ],
        ],
        'faq' => [
            ['Is a JWT encrypted?', 'Normally not. A signed JWT can be read by anyone who has it; the signature only shows that it was not changed. Do not put secrets in the payload.'],
            ['Does decoding a token prove that it is valid?', 'No. Anyone can create a token with any content. Your server must verify the signature with the right key and algorithm, and check `exp`, `iss` and `aud`.'],
            ['Is it safe to paste a token here?', 'The token is decoded in your browser and not sent to our server. A live token still grants access to whoever holds it, so prefer expired or test tokens on any website.'],
        ],
        'related' => ['base64', 'timestamp', 'json'],
    ],

    'timestamp' => [
        'name' => 'Timestamp Converter',
        'description' => 'Convert Unix timestamps to dates and vice versa',
        'icon' => 'timestamp',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is a Unix timestamp?',
        'answer' => 'A Unix timestamp is the number of seconds since January 1, 1970, 00:00:00 UTC, not counting leap seconds. This tool converts timestamps in seconds or milliseconds to local time, UTC and ISO 8601, and converts dates back to timestamps.',
        'steps' => [
            'Enter a timestamp and choose seconds or milliseconds.',
            'Read the local, UTC and ISO 8601 dates.',
            'To go the other way, pick a date, a time and either local time or UTC.',
        ],
        'example' => ['input' => '1700000000', 'output' => 'Tue, 14 Nov 2023 22:13:20 GMT'],
        'table' => [
            'title' => 'Get the current Unix timestamp',
            'head' => ['Language', 'Code'],
            'rows' => [
                ['JavaScript', '`Math.floor(Date.now() / 1000)`'],
                ['PHP', '`time()`'],
                ['Python', '`int(time.time())`'],
                ['Go', '`time.Now().Unix()`'],
                ['Bash', '`date +%s`'],
                ['MySQL', '`SELECT UNIX_TIMESTAMP();`'],
                ['PostgreSQL', '`SELECT EXTRACT(EPOCH FROM now())::bigint;`'],
            ],
        ],
        'faq' => [
            ['How do I tell seconds from milliseconds?', 'Count the digits. Current timestamps have 10 digits in seconds and 13 in milliseconds.'],
            ['Does a Unix timestamp have a time zone?', 'No. It counts from a fixed moment in UTC, so it is the same everywhere. The time zone only matters when you display it as a date.'],
            ['What is the year 2038 problem?', 'Systems that store timestamps as signed 32-bit integers overflow after January 19, 2038, 03:14:07 UTC. 64-bit timestamps are not affected.'],
        ],
        'related' => ['cron', 'jwt', 'uuid'],
    ],

    'diff' => [
        'name' => 'Diff Checker',
        'description' => 'Compare two texts and highlight differences',
        'icon' => 'diff',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What is the Diff Checker?',
        'answer' => 'The Diff Checker compares two texts line by line and shows added, removed and unchanged lines side by side. It can ignore differences in whitespace and letter case.',
        'steps' => [
            'Paste the original text and the modified text.',
            'Choose whether to ignore whitespace or case.',
            'Compare, and read the highlighted lines.',
        ],
        'faq' => [
            ['How does the comparison work?', 'It finds the longest common subsequence of lines, the same idea behind `git diff`. Lines in both texts are unchanged, and the rest are marked as added or removed.'],
            ['Why is a changed line shown as removed and added?', 'The comparison works on whole lines, so an edited line appears as the old version removed and the new version added.'],
            ['How do I compare two JSON files?', 'Format both with the same indentation and sorted keys first, so that only real changes show up. The JSON Formatter does both.'],
        ],
        'related' => ['json', 'sort-lines', 'regex'],
    ],

    'sort-lines' => [
        'name' => 'Sort Lines',
        'description' => 'Sort, deduplicate, reverse, and shuffle text lines',
        'icon' => 'sort',
        'runs' => 'browser',
        'updated' => '2026-12-12',
        'question' => 'What does Sort Lines do?',
        'answer' => 'Sort Lines reorders a list with one item per line: alphabetically, numerically, by length or in natural order. It can also remove duplicates, reverse the list or shuffle it, and optionally trims whitespace and drops empty lines.',
        'steps' => [
            'Paste your list, one item per line.',
            'Set the options for case, whitespace and empty lines.',
            'Choose an action and copy the result.',
        ],
        'example' => [
            'input' => "file10.txt\nfile2.txt\nfile1.txt",
            'output' => "file1.txt\nfile2.txt\nfile10.txt",
        ],
        'faq' => [
            ['What is natural sort order?', 'Natural sort compares numbers inside text by value, so `file2` comes before `file10`. A plain alphabetical sort compares character by character and puts `file10` first.'],
            ['Which line is kept when duplicates are removed?', 'The first one. The other lines keep their original order. Unless case-sensitive matching is on, `Apple` and `apple` count as duplicates.'],
            ['How do I do this on the command line?', 'On Linux, `sort file.txt` sorts, `sort -u` also removes duplicates, and `sort -V` sorts in natural order.'],
        ],
        'related' => ['diff', 'text-case', 'csv'],
    ],
];
