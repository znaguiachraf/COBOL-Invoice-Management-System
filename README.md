# COBOL Invoice Processor (Laravel)

Lightweight Laravel application that demonstrates a simple invoice processing workflow backed by a COBOL invoice processor. The repo includes a small web UI to create invoices, passes data to a COBOL program, and displays parsed results.

## What this is

- A Laravel-based web front-end for creating invoices and viewing processing results.
- Includes a COBOL program (in `cobol/invoice_processor/`) used to simulate or perform invoice processing.
- Uses SQLite for local development (file: `database/database.sqlite`).

## Quick features

- Create an invoice from the web UI.
- COBOL processor reads input and writes formatted output to `storage/app/output.txt`.
- Results are parsed and shown in `resources/views/result.blade.php`.

## Prerequisites

- macOS / Linux / Windows with a PHP development environment (this repo was developed with XAMPP on macOS).
- PHP 8+ recommended
- Composer
- Node.js + npm (for front-end assets)
- Optional: COBOL toolchain if you plan to compile/run the COBOL source locally

## Setup (local development)

1. Install PHP dependencies:

```bash
composer install
```

2. Install front-end dependencies and build assets (optional for dev):

```bash
npm install
npm run dev
```

3. Ensure the SQLite database file exists and is writable:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

4. Make storage writable (so the COBOL processor can write output):

```bash
mkdir -p storage/app
chmod -R ug+rwx storage bootstrap/cache
```

5. Run the dev server:

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

## COBOL processor notes

- COBOL source: `cobol/invoice_processor/invoice_processor.cob`.
- Input and output used by the web app are under `storage/app/` (look at `storage/app/input.txt` and `storage/app/output.txt`).
- If you don't have a COBOL runtime, the app ships with simple mocked input in `storage/app/input.txt` so the web UI and result page still work.

## Parsing and currency handling

The view `resources/views/result.blade.php` parses the COBOL output and normalizes currency strings (it strips symbols such as `$` or `Dh` before numeric conversion). If you need locale-specific parsing (e.g., comma as decimal separator), update the parsing logic accordingly.

## Tests

Run the PHPUnit tests:

```bash
./vendor/bin/phpunit
```

## Troubleshooting

- If nothing shows on the result page, check `storage/logs/laravel.log` for exceptions.
- Ensure `storage/app/output.txt` is writable and is being updated by the processor.
- If assets are missing or look broken, run `npm run dev` or `npm run build`.

