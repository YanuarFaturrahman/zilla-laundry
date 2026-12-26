# Zilla Laundry (Laravel + Rust)
Butuh PHP 8.2+, Composer, Rust (cargo). Di Windows jalankan lewat Git Bash.

1. `sh setup.sh` (sekali saja, butuh internet)
2. Terminal 1: `cd rust-service && cargo run`
3. Terminal 2: `cd web && php artisan serve`
4. Buka http://127.0.0.1:8000

PIN contoh: pemilik 482913, kasir 731640, cuci 259084. Ganti di `web/.env`.
Link status di WhatsApp baru bisa dibuka pelanggan setelah web di-hosting (atur APP_URL).
