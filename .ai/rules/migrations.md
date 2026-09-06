---
paths:
  - 'database/migrations/**'
---

# Migrations

## AI Armada migrations are vendor-owned

AI Armada package service providers discover and run their migrations automatically. Do not copy or publish package migrations into `database/migrations`; doing so runs the same migration twice. Application migrations may add application-specific columns or clean up application-created schema, but must not recreate vendor tables.

## Ticketing ownership

The ticketing package owns the `owner_*` columns and indexes on ticketing tables. The app must not add or remove those columns. The one-time cleanup migration for the old copied owner indexes may remain because it removes an index created by the former app-owned migration.
