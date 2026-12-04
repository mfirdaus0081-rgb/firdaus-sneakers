# TASKS.md

Tracker utama pengembangan **FIRDAUS-SNEAKERS**. Perbarui status di sini setiap kali ada pekerjaan yang selesai atau berubah.

## Status akhir implementasi

- [x] Fondasi CodeIgniter 3 (konfigurasi, routing, base controller, helper)
- [x] Skema database + seed (`database.sql`)
- [x] Model (`Category`, `Product`, `Admin`, `Setting`, `Analytics`)
- [x] Halaman publik (beranda, produk, detail, tentang kami, keranjang, checkout WhatsApp)
- [x] Panel admin (login, dashboard, kategori, produk + stok, pengaturan toko)
- [x] Analitik pengunjung dan produk paling sering dilihat
- [x] Proteksi CSRF, escaping output, rate limit login, validasi upload
- [x] Lint PHP seluruh `application/` dan uji alur utama lewat HTTP
- [ ] QA manual oleh pemilik toko (lihat checklist di bawah)

## Checklist QA manual

Uji di browser setelah database di-import dan `base_url` disesuaikan.

### Publik

- [ ] Beranda tampil: hero, kategori aktif, produk unggulan.
- [ ] `/produk` menampilkan 12 produk per halaman; filter kata kunci, kategori, dan urutan harga bekerja.
- [ ] Pagination produk berfungsi (maju/mundur dan mempertahankan filter).
- [ ] Detail produk: ukuran habis tidak bisa dipilih, batas qty mengikuti stok ukuran.
- [ ] Tambah ke keranjang, update qty, dan hapus item bekerja; total berubah sesuai.
- [ ] Checkout membuka WhatsApp dengan detail pesanan lengkap (nama, ukuran, qty, total, data pembeli).
- [ ] `/tentang-kami` menampilkan teks dan kontak dari pengaturan toko.
- [ ] Tampilan responsif di ponsel (menu hamburger, tabel admin bisa di-scroll).

### Admin

- [ ] Login dengan `admin@firdaussneakers.test` / `Firdaus#2026` berhasil.
- [ ] Login salah 5 kali menampilkan pesan rate limit.
- [ ] Logout hanya lewat tombol (POST) dan mengembalikan ke halaman login.
- [ ] Dashboard menampilkan pengunjung 30 hari, page views, produk/kategori, produk terpopuler, stok menipis.
- [ ] Kategori: tambah, edit, nonaktifkan, hapus (kategori yang masih dipakai produk ditolak).
- [ ] Produk: tambah dengan beberapa ukuran + stok, upload gambar, edit, ganti gambar, hapus (file gambar ikut terhapus).
- [ ] Produk nonaktif tidak muncul di toko; produk unggulan muncul di beranda.
- [ ] Pengaturan: ubah nama toko, WhatsApp, tagline, alamat, Instagram, tentang toko; perubahan langsung tampil di publik.
- [ ] Ganti nomor WhatsApp ke format `08...` lalu cek tautan `wa.me` memakai awalan `62`.

### Data & keamanan

- [ ] `database.sql` bisa di-import ulang tanpa error (idempotent).
- [ ] Hapus data uji dari `page_views`/`login_attempts` sebelum live (opsional).
- [ ] Ganti password admin dan `encryption_key` sebelum deploy.
- [ ] Pastikan `uploads/products/` writable dan akses PHP di dalamnya diblokir.
- [ ] Set `CI_ENV=production` di server produksi (menonaktifkan tampilan error detail).

## Batasan yang disepakati

- Checkout hanya mengarahkan ke WhatsApp; tidak ada tabel pesanan dan stok tidak berkurang otomatis.
- Satu gambar utama per produk; varian hanya ukuran.
- Satu akun admin hasil seed; belum ada UI ganti password atau manajemen admin.
- Belum ada automated test; verifikasi dilakukan manual.
- Analitik dihitung dari tabel `page_views` (tanpa cookie pihak ketiga); halaman admin tidak dicatat.

## Langkah deploy singkat

1. Import `database.sql` ke MySQL.
2. Sesuaikan `application/config/database.php` dan `base_url` di `application/config/config.php`.
3. Pastikan folder `application/cache/sessions/` dan `uploads/products/` writable.
4. Login admin, ganti pengaturan toko, lalu tambah produk asli.
5. Jalankan checklist QA manual di atas.
