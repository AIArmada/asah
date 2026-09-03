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

Flow checkout menggunakan DemoPaymentGateway supaya aliran pendaftaran boleh diuji tanpa credential pihak ketiga. Untuk live, gantikan binding PaymentGateway di AppServiceProvider dengan gateway pilihan dan tambah webhook/payment status handling.

## Tests

       php artisan test
