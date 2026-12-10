<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Katalog & keranjang

Pembeli melihat menu per kategori, mencari menu, memilih varian, lalu menyimpannya di keranjang.

| Alamat | Fungsi |
|---|---|
| `/` | Daftar menu, cari (`?q=`), filter kategori (`?kategori=`) |
| `/menu/{slug}` | Detail menu: varian, jumlah, catatan |
| `/keranjang` | Lihat, ubah jumlah, hapus, kosongkan |

Hal penting:
- Keranjang disimpan di session, bukan di database.
- Harga selalu dihitung ulang di server (`MenuItem::priceLines`): (harga dasar + tambahan varian) x jumlah.
- Menu, varian, dan catatan yang sama digabung menjadi satu baris, maksimal 50.

Data menu awal: `php artisan db:seed`. Tes: `php artisan test`.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Pesanan pembeli

Di bagian ini aku ngerjain alur checkout sampai pembeli bisa ngecek status pesanannya sendiri.

- **Checkout (`/checkout`):** Setelah item masuk ke keranjang, pembeli buka halaman checkout buat ngisi data pesanan kayak nama pemesan, jenis pesanan (`dine_in` atau `take_away`), nomor meja kalau makan di tempat, metode pembayaran, dan catatan. Pas disubmit, data pesanan, item-itemnya, sama log status awalnya kesimpan ke database, terus keranjang langsung dikosongin.
- **Pelacakan pesanan (`/pesanan` dan `/pesanan/{order}`):** Setelah checkout beres—atau lewat menu **Pesanan saya**—pembeli bisa lihat halaman detail pesanan lengkap dengan kode pesanan (seperti `SSG-...`), status pesanan terkini, daftar item dan total bayarnya, serta status pembayarannya. Pembeli juga bisa nyari atau buka lagi pesanan yang tercatat.

## Admin kasir

Area kasir ada di `/kasir` dan dilindungi PIN. Pembeli tidak bisa membukanya tanpa PIN.

### Login pakai PIN
1. Buka `http://localhost:8000/kasir/login`.
2. Masukkan PIN. Bawaannya `1234`, bisa diganti lewat `KASIR_PIN` di file `.env`.
3. Kalau PIN benar, kasir masuk dan tetap login selama 12 jam (atur lewat `KASIR_SESSION_HOURS` di `.env`).
4. Tombol keluar ada di sidebar. Saat keluar, sesi kasir dan keranjang POS ikut dihapus.

Kalau PIN salah, muncul pesan error. Percobaan login dibatasi maksimal 10 kali per 15 menit dari satu alamat IP. Kalau terlewat, kasir harus menunggu 15 menit.

Semua halaman kasir dijaga oleh middleware `kasir`. Kalau belum login, kasir otomatis diarahkan ke halaman PIN.

### Kelola menu
Buka menu **Menu** di sidebar (`/kasir/menu`). Di sini kasir bisa:
- **Tambah menu**: isi nama, kategori, harga, dan varian kalau ada. Data dicek dulu oleh `StoreMenuItemRequest`.
- **Ubah menu**: klik tombol ubah pada menu yang dipilih. Pengecekan data memakai `UpdateMenuItemRequest`.
- **Hapus menu**: menu hilang dari daftar. Riwayat pesanan lama tetap aman, karena nama dan harga sudah disalin ke setiap pesanan saat dibuat.
- **Tandai habis atau tersedia**: lewat tombol ketersediaan. Menu yang ditandai habis tidak bisa dipesan pembeli.

### Riwayat transaksi
Buka menu **Transaksi** di sidebar (`/kasir/transaksi`).
- Halaman ini menampilkan transaksi **per hari**. Bawaannya hari ini, tanggal lain bisa dipilih (tidak bisa memilih tanggal yang belum terjadi).
- Di atas daftar ada ringkasan: jumlah transaksi, total uang masuk, dan rincian tunai dan non-tunai.
- Transaksi yang dibatalkan tetap tampil, tapi **tidak dihitung** di ringkasan.
- Klik salah satu transaksi untuk membuka **struk**. Halaman struk siap dicetak dengan `Ctrl + P`.

### Tes
Tes akses kasir ada di `tests/Feature/KasirAksesTest.php`. Isinya mengecek bahwa halaman kasir tidak bisa dibuka tanpa login, PIN yang salah ditolak, dan PIN yang benar bisa membuka halaman kelola menu. Jalankan dengan:
```bash
php artisan test
```

## Kasir & POS

Kasir masuk lewat `/kasir/login` dengan PIN. Setelah masuk, halaman utama kasir menampilkan daftar pesanan yang dibuat pembeli.

Pesanan masuk dan pembayaran. Kasir membuka satu pesanan, memilih pembayaran (tunai atau QRIS), lalu mengonfirmasinya. Setelah itu kasir mengubah status pesanan sesuai tahapnya, misalnya sedang diproses, siap, atau selesai. Pesanan juga bisa dibatalkan.

POS (Kasir). Dipakai untuk penjualan langsung di tempat tanpa lewat pembeli. Kasir memilih menu, mengatur jumlah dan varian di keranjang POS, lalu membayar. Transaksi yang selesai tercatat di riwayat transaksi.