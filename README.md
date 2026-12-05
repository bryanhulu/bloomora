# Bloomora — Flower Shop Management System

Bloomora adalah contoh project toko bunga sederhana dengan Laravel 12, Blade, MySQL, dan Bootstrap 5. Pengunjung dapat melihat koleksi dan memesan lewat WhatsApp; admin dapat mengelola produk, penjualan, dan pengeluaran.

## Tahap 1 — Siapkan Laragon

1. Jalankan Apache dan MySQL dari Laragon.
2. Buat database MySQL bernama `bloomora_db` melalui phpMyAdmin atau HeidiSQL.
3. Pastikan PHP 8.2 atau yang lebih baru, Composer, dan Node.js tersedia.

## Tahap 2 — Atur konfigurasi

Project sudah berisi `.env`. Periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai pengaturan MySQL Laragon. Nilai awal menggunakan `root` tanpa password.

Tambahkan Unsplash Access Key pada `UNSPLASH_ACCESS_KEY` bila ingin memakai pencarian gambar Unsplash dari halaman admin. Key hanya digunakan oleh server Laravel. Bila belum tersedia, masukkan URL gambar secara manual atau biarkan kosong untuk memakai gambar fallback. Nomor WhatsApp admin dapat diubah pada `BLOOMORA_WHATSAPP` dalam format kode negara tanpa tanda `+`.

## Tahap 3 — Buat database dan data awal

```bash
php artisan migrate --seed
```

Migration membuat tabel `admins`, `categories`, `products`, `transactions`, `expenses`, dan tabel bawaan Laravel untuk sesi/cache/queue. Seeder menambahkan admin demo, kategori, dan lima contoh bunga dengan URL foto Unsplash.

## Tahap 4 — Jalankan aplikasi

```bash
npm install
npm run build
php artisan serve
```

Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`. Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah. Project juga dapat ditempatkan di folder `www` Laragon lalu dibuka melalui virtual host Laragon.

## Login demo

- Email: `admin@bloomora.test`
- Password: `password`

Ganti kredensial demo sebelum aplikasi dipakai di luar tugas kuliah. Seeder menyimpan password menggunakan hashing Laravel.

## Fitur dan struktur singkat

- Website publik: `/`, `/catalog`, dan `/products/{id}`.
- Pembelian demo: tambah bunga ke keranjang, isi data penerima di `/checkout`, lalu lihat konfirmasi pesanan. Tidak ada pembayaran atau pengiriman sungguhan yang diproses.
- Admin: `/admin/login`, dashboard `/admin`, produk, pesanan website, transaksi, dan pengeluaran. Status pesanan website dapat dikelola dari menu **Pesanan website**; pemasukan dihitung setelah pesanan berstatus selesai.
- `app/Models`: relasi Eloquent Category–Product–Transaction.
- `app/Http/Controllers`: controller sederhana untuk halaman publik dan admin.
- `database/migrations`: struktur tabel dan foreign key, termasuk `orders` dan `order_items` untuk menyimpan checkout serta snapshot harga produk.
- `database/seeders/DatabaseSeeder.php`: akun demo serta katalog awal.
- `resources/views/public` dan `resources/views/admin`: tampilan Blade yang dipisah.

Pemasukan dashboard adalah jumlah `total_price` seluruh penjualan; pengeluaran adalah jumlah `amount` seluruh catatan; saldo bersih adalah selisih keduanya. Total penjualan dihitung di server dari harga produk saat transaksi dicatat. Produk yang sudah memiliki transaksi tidak dapat dihapus agar riwayat penjualan tetap utuh.

Bootstrap 5 dan Chart.js dimuat dari CDN. GSAP mengatur entrance hero, Motion menampilkan kartu saat masuk layar, dan Lenis menangani smooth scroll pada halaman publik. Jangan menganimasikan elemen yang sama dengan dua library sekaligus.

## Pengujian

```bash
php artisan test
npm run build
```

Tes menggunakan SQLite in-memory, sehingga tidak memerlukan database MySQL Laragon.
