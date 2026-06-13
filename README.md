
## Proyek Aplikasi Blog - Sistem Manajemen Konten (CMS) & halaman pengunjung

proyek ini dikembangkan untuk memenuhi syarat ujian akhir semester (UAS) mata kuliah pemrograman web

## identitas mahasiswa



- Nama Lengkap : Safitri Suryandari
- NIM : 240605110074
- Dosen Pengampu : A'la Syauqi M.Kom.
- Proyek akademik : Proyek Aplikasi Blog (UAS Genap 2025/2026)
- Tautan Video YouTube : https://youtu.be/ruyZZUelSRw
  

## Deskripsi Aplikasi

aplikasi ini adalah platform blog dinamis yang dibangun menggunakan framework laravel dan basis data MySQL. fitur aplikasi ini terbagi menjadi dua ruang arsitektur utama :
1. Control Panel Administrator (CMS Panel) : Ruang terproteksi autentikasi yang digunakan penulis untuk mengelola siklus data (CRUD) kategori, penulis, dan artikel.
2. Halaman Publik Pengunjung (Visitor Page) : ruang bebas akses tanpa login yang menampilkan beberapa artikel terbaru, fitur penyaringan artikel berbasis kategori melalui widget samping.

## Panduan Menjalankan Aplikasi Secara Lokal
## 1. persyaratan Lingkungan Kerja 
- pastikan aplikasi laragon sudah berjalan aktif
- php versi >= 8.2 dan composer sudah terpasang di perangkat anda
- pastikan database nya sesuai dengan source code di file .env
- clone file .env.example ganti menjadi .env saja
- php artisan serve (untuk menjalankan dan mengetahui demonya)

## 2. Kloning Repositori
buka terminal di direktori root server lokal laragon anda (c:\laragon\www\), kemudian jalankan perintah :

git clone (Link github)
cd (nama folder)
security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
