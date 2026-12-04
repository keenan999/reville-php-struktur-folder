# RIVELLE — PHP E-commerce Demo

Website sepatu RIVELLE berbasis PHP dengan katalog bergaya fashion premium, terinspirasi pada tata letak dan fitur katalog fashion retail. Bukan salinan situs atau merek Lacoste.

## Cara menjalankan

1. Instal XAMPP, kemudian jalankan **Apache**.
2. Ekstrak folder `RIVELLE-PHP-Struktur-Folder` ke `C:\xampp\htdocs\`.
3. Buka **http://localhost/RIVELLE-PHP-Struktur-Folder/** pada browser.

Alternatif jika PHP sudah terpasang: buka terminal di folder project, jalankan `php -S localhost:8000`, kemudian akses `http://localhost:8000/`.

## Fitur yang sudah berjalan
- Beranda, katalog koleksi, detail produk, kategori, pencarian dan pengurutan.
- Pilihan ukuran sepatu.
- Keranjang belanja berbasis PHP session (tambah, ubah jumlah, hapus).
- Tampilan responsif untuk desktop dan ponsel.
- Foto sepatu berupa aset ilustrasi SVG lokal (demo, bukan foto produk asli).

## Yang belum diimplementasikan
- Database MySQL, autentikasi/login, fitur favorit permanen, stok, admin CRUD, ongkir, transaksi nyata, dan payment gateway.
- Halaman-halaman tersebut adalah placeholder agar tidak menampilkan fungsi palsu.

## Struktur utama
- `index.php` — beranda.
- `pages/` — katalog, detail, keranjang, dan halaman lain.
- `includes/` — header, navbar, footer, fungsi bersama.
- `config/` — konfigurasi app.
- `data/products.php` — data produk sementara.
- `assets/css/` — desain, termasuk responsif.
- `assets/images/products/` — ilustrasi sepatu lokal.
- `actions/` — tindakan keranjang.

## Catatan
Data dan harga produk hanyalah contoh. Sebelum dipakai untuk bisnis sungguhan, buat database dan keamanan web, termasuk otorisasi admin, CSRF protection, validasi backend, manajemen stok, dan pembayaran resmi.
