# Catatan diskusi: Zilla Laundry
- Permintaan: website seperti foto (aplikasi "cuci"), full stack Laravel + Rust, nama usaha Zilla Laundry
- Peran: pemilik, kasir, bagian cuci (login PIN), pelanggan (halaman status tanpa login)
- Laravel: tampilan, data (SQLite), pembayaran; Rust (Axum): hitung total dan estimasi
- Halaman: Order, Order baru, Detail nota, Status pelanggan, Rekap, Layanan, Lainnya
- WhatsApp memakai link wa.me (kirim manual)
- Status: kode sudah dibuat, belum diuji jalan
- Revisi: desktop pakai menu di atas dan layout lebar; mobile tetap menu bawah
- Hosting: Vercel Container (Dockerfile.vercel: FrankenPHP + Rust) dengan database Postgres Neon; belum diuji deploy
- Berikutnya: push ke GitHub, import di Vercel, isi environment variables
