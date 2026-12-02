# Asah

Website katalog dan pendaftaran training AI untuk sesi online atau bersemuka.

## Design system

The canonical brand, interface and interaction specification is [**design.md**](design.md) (v2.0, 12 November 2026). It includes the six-colour **Precision × Play** identity, all four Play Lab games, the ASAH Effect, the exact Laravel file map and release QA requirements. Supporting implementation notes: [Play Lab](docs/play-lab.md) and [Precision × Play](docs/precision-play.md).

## Stack

- Laravel 13
- Livewire 4
- Filament 5
- Flux 2
- Pest 5
- PostgreSQL

## Setup

1. Salin .env.example ke .env dan isi connection PostgreSQL anda:

       DB_CONNECTION=pgsql
       DB_HOST=127.0.0.1
       DB_PORT=5432
       DB_DATABASE=asah
       DB_USERNAME=postgres
       DB_PASSWORD=

2. Pasang dependencies dan bina asset:

       composer install
       npm install
       npm run build

3. Jalankan migration dan data contoh:

       php artisan migrate --seed

   Untuk mencipta akaun admin demo dengan selamat, set ASAH_ADMIN_PASSWORD kepada password pilihan anda sebelum menjalankan seed. Email admin ialah admin@asah.test.

4. Buka aplikasi melalui Herd pada http://asah.test, atau gunakan:

       php artisan serve

Panel admin tersedia di /admin.

## Payment

Checkout uses CHIP Collect through `aiarmada/checkout` and `aiarmada/chip`. Set `CHIP_ENVIRONMENT=sandbox`, `CHIP_COLLECT_API_KEY` and `CHIP_COLLECT_BRAND_ID` for sandbox testing, then register the CHIP webhook at:

       https://your-domain.example/chip/webhooks

Keep `.env.example` free of credentials. Generate a unique application key with `php artisan key:generate` for each new environment, set an explicit strong admin password only when creating a demo account, and supply CHIP credentials through the deployment environment or a private `.env` file. Keep payment request and response logging disabled unless explicitly troubleshooting in a safe environment.

If credentials from an earlier committed example were ever used, revoke and replace the CHIP API key, reset any seeded default-password admin accounts, and plan rotation of any deployed application key that matches the exposed example (rotation invalidates encrypted sessions and may affect encrypted data). Removing values from the current file does not remove them from Git history.

Webhook signature verification must remain enabled with `CHIP_WEBHOOK_VERIFY_SIGNATURE=true`. `CHIP_COLLECT_WEBHOOK_PUBLIC_KEYS` must contain a JSON object mapping each CHIP webhook ID to the public key supplied by CHIP, for example `{"webhook-id":"public-key"}`. Replace the placeholder before deployment; an empty or placeholder mapping is not a valid production configuration.

After payment, the browser callback opens `/confirmation-session/{order_id}`. A checkout completed directly in the browser uses the signed `/confirmation/{order}` URL. Public website routes use English path segments, including `/courses`, `/checkout`, `/confirmation`, and `/past-trainings`.

The public website is currently English-only. Set `ASAH_CONTACT_EMAIL` to the address shown in the site footer and course interest links.

## Tests

       php artisan test

CI verifies the locked dependency installation, production frontend build, JavaScript regression tests, and the PHP suite on both SQLite and PostgreSQL 17. PostgreSQL uses an isolated ephemeral test database. To run locally against PostgreSQL, set `DB_CONNECTION=pgsql` and the connection variables for a dedicated disposable test database before running the suite. Never use the production database.

The PostgreSQL session timezone follows `APP_TIMEZONE` (default UTC), matching Laravel's datetime serialization. Keep this setting consistent across web, worker and scheduler processes. Existing timestamps written under mismatched session and application timezones may require a separate data audit; this change does not rewrite existing rows.

Commerce packages are installed from the sibling `../commerce/packages/*` path repository. Check out the Commerce revision specified by `COMMERCE_REF` in `.github/workflows/ci.yml` to reproduce CI's integration baseline; the Composer lock alone does not pin the contents of the symlinked packages.
