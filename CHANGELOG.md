# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.6.0] - 2026-12-24

### Security

- JSON tree view: keys in pasted JSON could run as JavaScript. Tree buttons no longer use inline handlers.

### Changed

- QR codes are generated with `qrcode-generator`, bundled with the site, instead of `qrcodejs` from a CDN.
- `POST /api/v1/base64/decode` also returns `encoding`: `utf-8`, or `hex` when the decoded bytes are not valid UTF-8.
- JSON tree paths use bracket notation for keys that are not plain identifiers, such as `$["a.b"]`.
- YAML to JSON writes dates as ISO 8601 strings instead of Unix timestamps.
- CSV Converter: repeated column names get a number (`name_2`), and columns without a name become `column_3`, so no value is dropped.
- Cron Parser: descriptions are more precise, such as "from 9:00 AM to 5:59 PM".

### Fixed

- JSON tree view: expanding and copying work for keys and values that contain quotes.
- Regex Tester: a pattern that can match nothing no longer freezes the page on emoji with the `u` flag.
- QR Code Generator: accents, Arabic, emoji and other non-ASCII text scan correctly. Text that is too long shows an error instead of leaving the previous code on screen.
- Decoding Base64 or URL-encoded bytes that are not valid UTF-8 no longer returns a server error.
- JSON Formatter: large integers and decimals such as `1.0` keep the way they were written, and Repair no longer changes text inside strings.
- YAML/JSON Converter: `{}` and `[]` are no longer mixed up, and large integers in JSON keep their value.
- CSV to PHP: values such as `01234`, `08999` and `1e5` are quoted, and double quotes are no longer escaped with a backslash.
- CSV to SQL: short rows are filled with `NULL`, and backticks in names are escaped.
- CSV Converter: a byte order mark is no longer part of the first column name.
- Cron Parser: hour ranges, and hours combined with a minute step, are included in the description.
- Timestamp Converter: "Set to Now" is correct around midnight and in UTC mode.
- HTML Entity Encoder: emoji become one valid entity.
- Slug Generator: Polish, Turkish, Romanian and Vietnamese letters are converted instead of removed.
- Text Case Converter: punctuation is removed from identifiers, and accented letters are capitalized.
- JSON to TypeScript: keys such as `date` or `array` no longer redefine built-in types.

## [1.5.1] - 2026-12-13

### Changed

- Visitor statistics use the tracker's GDPR safe mode by default: no IP address, full user agent or precise location is stored, and the one-year cookie is no longer set. Set `VISITOR_TRACKER_GDPR_SAFE=false` to go back.
- Google Analytics loads only after the visitor accepts. The choice can be changed from the footer or the privacy page.

### Added

- Visitor records older than `VISITOR_TRACKER_RETENTION_DAYS` (90 by default) are deleted once a day.

### Fixed

- The old one-year visitor cookie is removed from browsers that still have it.

## [1.5.0] - 2026-12-12

### Added

- New tools: JSON to TypeScript, Chmod Calculator, Subnet Calculator and HTTP Status Codes.
- Every tool page now has a guide: definition, steps, worked example, reference table, FAQ and related tools.
- `llms.txt`, and structured data (`WebApplication`, `BreadcrumbList`, `FAQPage`) for every tool.
- `robots.txt` is now a static file that names the sitemap. The sitemap includes last-modified dates.

### Changed

- All tool metadata and text lives in `resources/content/tools.php`.
- `www.` redirects to the canonical host, and canonical URLs always use https.
- The UUID validator accepts versions 6, 7 and 8.
- The deploy workflow rebuilds assets when views change, because Tailwind reads its classes from them.

### Fixed

- CSV: rows starting with a quoted field that contains the delimiter were split in the wrong place, as were quoted line breaks.
- CSV: the tab delimiter had no effect.
- API: leading and trailing whitespace was removed from input, which gave wrong hashes and encodings.
- HTML Entity Encoder: a syntax error stopped the whole tool from working.
- Cron Parser: next run times were missing for schedules more than a week away, and day-of-month and day-of-week are now combined the way cron does.
- QR Code Generator: SVG downloads are exact, and light foreground colors no longer give an empty file.
- URLs with a trailing slash redirected to a duplicate page under `/public`.
- Privacy page: it now describes the visitor statistics, Google Analytics, cookies and IP lookups the site uses, and follows the tracker's configuration.

## [1.4.1] - 2026-11-14

### Fixed

- Remove public-facing visitor-tracker tool page — the package is an internal
  analytics dependency, not a user-facing tool.
- Update `ghdj/laravel-visitor-tracker` to v1.2.0: calendar-bounded dashboard
  periods, bounce-rate accuracy fix, period-scoped caching, and XSS patch on
  the `?period=` parameter.

### Operations

- Deploy workflow skips `composer install` and `npm run build` when their
  respective lockfiles haven't changed, cutting deploy time on content-only
  pushes.

## [1.4.0] - 2026-04-28

### Added

- **Visitor Tracker**: First-party visitor analytics for dev-tools.online,
  powered by the `ghdj/laravel-visitor-tracker` package.
  - New `/tools/visitor-tracker` public-facing tool page (and sitemap entry)
  - `TrackVisitor` middleware wired into the `web` group so all web requests
    are recorded
  - Built-in dashboard at `/admin/visitor-tracker`, with env-driven auth:
    token-based locally, `allow_unprotected` in production where Cloudflare
    Access gates `/admin/*` at the edge
  - Geolocation enabled (ip-api provider) for country breakdowns
  - Test scaffolding: `phpunit.xml`, `tests/TestCase.php`, and unit/feature
    tests for the Base64, CSV, Markdown, SQL, and YAML services/APIs

### Operations

- New `cron/migrate.php` entrypoint that bootstraps Laravel and runs
  `migrate --force`, used by the OVH cron to apply package migrations on
  shared hosting.
- Deploy workflow (`deploy.yml`) now strips `database/*.sqlite*` and
  `bootstrap/cache/*.php` from the build before SFTP, so dev artifacts
  never reach production and the server re-caches config/routes after
  deploy.
- `.gitignore` excludes local SQLite databases and cached bootstrap files.
- Tests workflow (`tests.yml`) sets `VISITOR_TRACKER_DASHBOARD_ENABLED=false`
  so the package's boot-time auth guard does not trip during CI.

### Operator notes

When deploying to a fresh environment, set in the server `.env`:

- `VISITOR_TRACKER_ALLOW_UNPROTECTED=true` (or `VISITOR_TRACKER_TOKEN=...`)
  — required, otherwise the package's service provider throws on boot.
- `DB_CONNECTION=sqlite` if no DB server is available.

## [1.3.0] - 2025-12-15

### Added

- **Sort Lines**: New text line manipulation tool
  - Sort alphabetically (A-Z, Z-A)
  - Natural sort for alphanumeric strings (file1, file2, file10)
  - Numeric sort (ascending/descending)
  - Sort by line length
  - Reverse line order
  - Remove duplicates (dedupe)
  - Shuffle/randomize lines
  - Options: case sensitive, trim whitespace, remove empty lines

## [1.2.1] - 2025-12-15

### Fixed

- Code Editor: Fix PHP parse error when loading the page (`<?php` string in JavaScript was interpreted as PHP tag)

## [1.2.0] - 2025-12-15

### Added

- **Regex Tester**: Live regular expression testing with match highlighting
  - Real-time pattern matching with visual feedback
  - Support for global, case-insensitive, and multiline flags
  - Match groups extraction and display

- **JWT Decoder**: Decode and inspect JSON Web Tokens
  - Header and payload extraction
  - Expiration time validation
  - Signature verification status

- **Timestamp Converter**: Unix timestamp to human-readable date conversion
  - Bidirectional conversion (timestamp ↔ date)
  - Multiple timezone support
  - Current timestamp display

- **Diff Checker**: Side-by-side text comparison tool
  - Line-by-line diff visualization
  - Added/removed line highlighting
  - Unified and split view modes

- **Cron Expression Parser**: Parse and explain cron expressions
  - Human-readable cron schedule explanation
  - Next execution times preview
  - Common cron presets

- **Lorem Ipsum Generator**: Generate placeholder text
  - Paragraphs, sentences, or words generation
  - Configurable output length
  - Start with "Lorem ipsum" option

- **Password Generator**: Generate secure random passwords
  - Configurable length and character sets
  - Uppercase, lowercase, numbers, symbols options
  - Password strength indicator

- **Text Case Converter**: Convert between 13 text case formats
  - lowercase, UPPERCASE, Title Case, Sentence case
  - camelCase, PascalCase, snake_case, kebab-case
  - CONSTANT_CASE, dot.case, path/case, and more

- **HTML Entity Encoder**: Encode and decode HTML entities
  - Named entities (e.g., &amp;, &lt;, &gt;)
  - Numeric entities support
  - Bulk encoding/decoding

- **QR Code Generator**: Generate QR codes from text or URLs
  - Customizable size and error correction
  - Download as PNG
  - Real-time preview

- **Color Picker**: Color format converter
  - HEX, RGB, HSL, CMYK formats
  - Visual color picker
  - Color palette suggestions

- **Slug Generator**: Create URL-friendly slugs from text
  - Configurable separator (hyphen, underscore)
  - Unicode transliteration
  - Length limiting option

- **Base Converter**: Number base conversion tool
  - Binary, Octal, Decimal, Hexadecimal
  - Bit visualization
  - Instant conversion between bases

### Enhanced

- **Code Editor**: Major enhancements
  - Dynamic tab system with add/close functionality
  - Console output capture (log, info, warn, error)
  - Keyboard shortcuts help modal
  - Word wrap and minimap toggle controls
  - Download all files as ZIP

- **JSON Parser**: Added interactive tree view
  - Collapsible tree structure
  - Node type indicators
  - Copy path to clipboard

- **Theme Toggle**: Redesigned with animated day/night scene
  - Smooth transition animations
  - Sun/moon visual elements

### Other

- Added Privacy Policy page
- Added About page
- Integrated Google Analytics 4 tracking

## [1.1.0] - 2024-11-30

### Added

- **UUID Generator**: Generate, validate, and format UUIDs
  - UUID v4 generation (single or bulk up to 100)
  - Format options: lowercase, uppercase, no-hyphens, braces, URN
  - UUID validation with version and variant detection

- **Hash Generator**: Generate cryptographic hashes
  - Supported algorithms: MD5, SHA-1, SHA-256, SHA-384, SHA-512
  - Generate all hashes at once or select specific algorithm
  - Hash verification with auto-detection of algorithm by length

- **URL Encoder/Decoder**: Encode, decode, and parse URLs
  - Component encoding (rawurlencode) and full encoding (urlencode)
  - URL decoding
  - URL parsing with query parameter extraction
  - URL building from components

### Changed

- Updated home page to display all 9 tools
- Updated version to v1.1.0
- Deploy workflow now triggers on release publish instead of push to main

### Technical Details

- 66 new tests added (total: 270 tests, 719 assertions)
- New service classes: UuidService, HashService, UrlEncoderService
- New API endpoints: 7 new routes for UUID, Hash, and URL tools

## [1.0.0] - 2024-11-30

### Added

- **CSV Converter**: Convert CSV to JSON, SQL INSERT statements, or PHP arrays
  - Support for custom delimiters (comma, tab, pipe, semicolon)
  - Configurable table name for SQL output
  - Handles quoted fields, unicode, and edge cases

- **YAML/JSON Converter**: Bidirectional conversion between YAML and JSON
  - YAML to JSON conversion
  - JSON to YAML conversion
  - Pretty-printed output

- **Markdown Preview**: Live markdown preview with HTML export
  - GitHub Flavored Markdown support
  - Tables, task lists, strikethrough
  - Code block syntax highlighting

- **SQL Formatter**: Format and beautify SQL queries
  - Format mode for readable output
  - Compress mode for minified output
  - Supports complex queries (JOINs, subqueries, etc.)

- **Base64 Encoder/Decoder**: Text and file encoding/decoding
  - Text to Base64 encoding
  - Base64 to text decoding
  - File upload support (up to 5MB)

- **UI Features**:
  - Dark/light theme toggle with localStorage persistence
  - Mobile responsive design
  - Copy-to-clipboard on all outputs
  - CDN-based assets (Tailwind CSS, Alpine.js)

- **Infrastructure**:
  - GitHub Actions workflow for automated testing (PHP 8.1, 8.2, 8.3)
  - GitHub Actions workflow for automated deployment via SFTP
  - Shared hosting compatible (no database required)
  - Deployment script for easy setup

### Technical Details

- Built with Laravel 12
- File-based sessions and cache
- RESTful API endpoints for all tools
- 146 tests with 386 assertions

[1.6.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.6.0
[1.5.1]: https://github.com/GhDj/dev-tools/releases/tag/v1.5.1
[1.5.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.5.0
[1.4.1]: https://github.com/GhDj/dev-tools/releases/tag/v1.4.1
[1.4.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.4.0
[1.3.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.3.0
[1.2.1]: https://github.com/GhDj/dev-tools/releases/tag/v1.2.1
[1.2.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.2.0
[1.1.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.1.0
[1.0.0]: https://github.com/GhDj/dev-tools/releases/tag/v1.0.0
