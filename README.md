# Sosiego

Aplikasi pemesanan dan kasir untuk kedai kopi Sosiego. Pembeli memesan lewat web tanpa perlu membuat akun, lalu membayar tunai di kasir atau lewat QRIS. Kasir menerima pembayaran dan memproses pesanan.

Lokasi: Plaza Soedirman, Cilacap. Buka setiap hari pukul 16.00 sampai 00.00.

## Daftar isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Cara menjalankan](#cara-menjalankan)
- [Katalog dan keranjang](#katalog-dan-keranjang)
- [Pesanan pembeli](#pesanan-pembeli)
- [Admin kasir](#admin-kasir)
- [Kasir dan POS](#kasir-dan-pos)
- [Kategori menu](#kategori-menu)
- [REST API](#rest-api)
- [Tes](#tes)
- [Pembagian tugas](#pembagian-tugas)

## Fitur

| Pembeli | Kasir |
|---|---|
| Melihat, mencari, dan menyaring menu | Login dengan PIN |
| Memilih varian dan mengisi keranjang | Menerima pesanan dan pembayaran |
| Checkout (makan di tempat atau bawa pulang) | Penjualan langsung (POS) |
| Melacak status pesanan | Mengelola menu dan kategori |
| | Riwayat transaksi dan struk |

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Blade dan Bootstrap 5
- SQLite (bawaan) atau MySQL

## Cara menjalankan

```bash
git clone https://github.com/rizallnurdianto/Sosiego.git
cd Sosiego
composer setup
php artisan db:seed
php artisan serve
```

Buka `http://localhost:8000` untuk halaman pembeli, dan `http://localhost:8000/kasir` untuk halaman kasir.

Untuk memakai MySQL, buat database kosong, lalu ubah `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sosiego
DB_USERNAME=root
DB_PASSWORD=
```

Setelah itu jalankan `php artisan migrate --seed`.

| Pengaturan di `.env` | Fungsi | Bawaan |
|---|---|---|
| `KASIR_PIN` | PIN kasir | `1234` |
| `KASIR_SESSION_HOURS` | Lama sesi login kasir (jam) | `12` |
| `APP_TIMEZONE` | Zona waktu | `Asia/Jakarta` |

Ganti PIN bawaan sebelum aplikasi dipakai sungguhan.

## Katalog dan keranjang

| Alamat | Fungsi |
|---|---|
| `/` | Daftar menu, cari (`?q=`), saring kategori (`?kategori=`) |
| `/menu/{slug}` | Detail menu: varian, jumlah, catatan |
| `/keranjang` | Lihat, ubah jumlah, hapus, dan kosongkan |

- Keranjang disimpan di session, bukan di database.
- Harga selalu dihitung ulang di server (`MenuItem::priceLines`): (harga dasar + tambahan varian) x jumlah.
- Menu, varian, dan catatan yang sama digabung menjadi satu baris, maksimal 50.
- Foto menu ada di `public/images/menu/` dengan nama file sesuai slug menu. Pasang dengan `php artisan db:seed --class=MenuImageSeeder`.

## Pesanan pembeli

- **Checkout (`/checkout`):** pembeli mengisi nama, jenis pesanan (makan di tempat atau bawa pulang), nomor meja (untuk makan di tempat, supaya pesanan bisa diantar ke meja), metode pembayaran, dan catatan. Saat dikirim, pesanan, rinciannya, dan log status awal disimpan, lalu keranjang dikosongkan.
- **Pelacakan (`/pesanan` dan `/pesanan/{kode}`):** pembeli melihat kode pesanan (`SSG-...`), status terkini, daftar item, total, dan status pembayaran. Pesanan juga bisa dicari memakai kodenya.

## Admin kasir

Semua halaman kasir dijaga middleware `kasir`. Tanpa login, pengunjung diarahkan ke halaman PIN.

**Login**

- Buka `/kasir/login` dan masukkan PIN.
- Percobaan login dibatasi 10 kali per 15 menit dari satu alamat IP.
- Saat keluar, sesi kasir dan keranjang POS ikut dihapus.

**Kelola menu (`/kasir/menu`)**

- Tambah dan ubah menu beserta variannya.
- Hapus menu. Riwayat pesanan lama tetap ada, karena nama dan harga disalin ke setiap pesanan.
- Tandai menu habis atau tersedia.

**Riwayat transaksi (`/kasir/transaksi`)**

- Ditampilkan per hari, beserta ringkasan jumlah transaksi, total, tunai, dan non-tunai.
- Transaksi yang dibatalkan tetap tampil, tetapi tidak dihitung dalam ringkasan.
- Setiap transaksi punya struk yang siap dicetak.

## Kasir dan POS

- **Pesanan masuk (`/kasir`):** pesanan ditampilkan per status, yaitu Baru, Diproses, Selesai, dan Dibatalkan.
- **Pembayaran:** tunai (dengan hitungan kembalian) atau QRIS.
- **POS (`/kasir/pos`):** penjualan langsung di tempat. Transaksinya langsung tercatat di riwayat.

## Kategori menu

Dikelola di `/kasir/kategori`.

- Tambah, lihat, ubah, dan hapus kategori.
- Nomor urutan tidak pernah kembar. Kategori lain bergeser otomatis.
- **Menghapus kategori juga menghapus semua menu di dalamnya.** Riwayat pesanan dan transaksi tetap tersimpan.
- Validasi server: nama wajib dan unik (maksimal 50 karakter), catatan maksimal 150 karakter, urutan 1 sampai 1000.

## REST API

Hanya `GET`, hasilnya JSON.

| Alamat | Hasil |
|---|---|
| `/api/categories` | Semua kategori beserta jumlah menunya |
| `/api/categories/{id}` | Satu kategori beserta menunya, atau 404 |

## Tes

```bash
php artisan test
```

Tes memakai database SQLite di memori (diatur di `phpunit.xml`). Jangan arahkan tes ke database asli, karena isinya akan dikosongkan.

## Pembagian tugas

| Anggota | Bagian |
|---|---|
| Rizal Nurdianto | Katalog, keranjang, dan kategori menu |
| Aditya Atha Maulana | Checkout dan pesanan pembeli |
| Farrel Panji Baskoro | Pesanan masuk, pembayaran, dan POS |
| Fahmi Ihfa Khairiyah | Login kasir, kelola menu, dan riwayat transaksi |
