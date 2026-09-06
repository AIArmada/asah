# Asah

Website katalog dan pendaftaran training AI untuk sesi online atau bersemuka.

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

Checkout menggunakan CHIP Collect melalui `aiarmada/checkout` dan `aiarmada/chip`. Tetapkan `CHIP_ENVIRONMENT=sandbox`, `CHIP_COLLECT_API_KEY` dan `CHIP_COLLECT_BRAND_ID` untuk ujian sandbox, kemudian daftarkan webhook CHIP kepada:

       https://your-domain.example/chip/webhooks

Signature webhook wajib diaktifkan. `CHIP_COLLECT_WEBHOOK_PUBLIC_KEYS` menerima JSON mapping webhook ID kepada public key yang diberikan CHIP. Selepas bayaran berjaya, callback CHIP menggunakan sesi browser untuk membuka `/confirmation-session/{order_id}`; checkout terus yang selesai dalam browser menggunakan pautan pengesahan bertandatangan di `/confirmation/{order}`.

## Tests

       php artisan test
