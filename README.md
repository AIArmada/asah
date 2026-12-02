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

## Deployment verification

Run the following checks separately in staging and production before deploying a Commerce revision.

- Treat historical application keys, administrator passwords and CHIP API keys from the public repository as exposed. Compare them privately against effective configuration and administrator password hashes, without printing values. Revoke any previously issued exposed CHIP key, reset affected administrator passwords and rotate affected application keys after planning encrypted-data recovery and session invalidation. Public webhook verification keys and brand IDs are identifiers, not authentication secrets. Verify that only authorized webhooks are mapped to their current public keys.
- Match the sibling Commerce checkout to the exact `COMMERCE_REF` in CI (`git -C ../commerce rev-parse HEAD`; `git -C ../commerce status --porcelain` must be empty), then run `composer install --prefer-dist --no-interaction`. Run the same release and effective configuration on web, worker and scheduler processes. Rebuild the configuration cache and restart long-lived processes when deploying configuration changes.
- For existing PostgreSQL databases, check the migration ledger and settings schema before running migrations:

      SELECT migration, batch FROM migrations
      WHERE migration IN ('2022_12_14_083707_create_settings_table',
                          '1970_01_01_000001_create_settings_table');
      SELECT column_name, data_type, datetime_precision, is_nullable
      FROM information_schema.columns
      WHERE table_schema = current_schema() AND table_name = 'settings'
      ORDER BY ordinal_position;

  The canonical migration is `../commerce/packages/commerce-support/database/migrations/1970_01_01_000001_create_settings_table.php`. It creates the table unconditionally. Fresh databases need no special handling. If a database already has the settings table from the removed application migration, do not rerun table creation or blindly add a migration record. Back up the database, stop writes, and verify the actual table matches the canonical migration (including ID, unique group/name constraint, payload type and timestamp types). The old PostgreSQL migration used JSON and timezone-less timestamps; the canonical migration defaults to JSONB and timezone-aware timestamps. If those types differ and the canonical configured payload type is JSONB, review a one-time schema conversion on a database copy before deployment. For the old PostgreSQL schema, the following statements illustrate the conversion; substitute the independently verified historical timezone (do not assume UTC or Malaysia time), and confirm the precision and nullability against the actual schema. Do not execute if historical timestamps have mixed or unknown origins. Run any approved schema conversion and ledger reconciliation in the same transaction, after verifying the old entry occurs exactly once and the canonical entry does not exist:

      BEGIN;
      ALTER TABLE settings
        ALTER COLUMN payload TYPE jsonb USING payload::jsonb,
        ALTER COLUMN created_at TYPE timestamp(0) with time zone
          USING created_at AT TIME ZONE '<verified historical timezone>',
        ALTER COLUMN updated_at TYPE timestamp(0) with time zone
          USING updated_at AT TIME ZONE '<verified historical timezone>';

  If the actual schema is already canonical, use only the ledger reconciliation. In either case verify the schema before changing the ledger:

      -- BEGIN; (only if no transaction is already open)
      UPDATE migrations
      SET migration = '1970_01_01_000001_create_settings_table'
      WHERE migration = '2022_12_14_083707_create_settings_table'
        AND NOT EXISTS (
          SELECT 1 FROM migrations
          WHERE migration = '1970_01_01_000001_create_settings_table'
        );
      -- Verify UPDATE 1 and the canonical entry before committing.
      COMMIT;

  Start a transaction explicitly if no schema conversion is needed. Roll back rather than committing if the schema or ledger does not match. The isolated PostgreSQL rehearsal reproduced SQLSTATE 42P07 before reconciliation and returned `Nothing to migrate` after conversion and ledger reconciliation; it did not inspect or convert production data. Use a reviewed deployment procedure rather than a compatibility migration, table recreation or blind backfill. Run `php artisan migrate:status`, `php artisan migrate --pretend --force` and then `php artisan migrate --force` after review. Pretend mode emits SQL but does not prove that the SQL will execute against existing data.
- Compare `config('app.timezone')`, `config('database.connections.pgsql.timezone')` and the result of PostgreSQL `SHOW TIME ZONE` from the web, queue and scheduler runtime. Audit timestamps in `event_occurrences`, `ticket_types` and `event_registrations` against independently recorded event times, payment records and logs if the prior app and database session zones differed. Do not blanket-shift historical timestamps.
- Verify that the event with slug `ai-data-masterclass` has title `Data to Decisions with AI` in each active database. Update that single record through the normal event editor if it differs; do not reintroduce a presentation override or rerun the entire seeder in production.
