# SITIKA - Sistem Tiket IT Helpdesk

Aplikasi helpdesk berbasis web untuk pelaporan dan penanganan insiden IT, dibangun menggunakan CodeIgniter 4.

**1. Kebutuhan Sistem & Instalasi**
* Membutuhkan PHP 8.1+ dan server MySQL/MariaDB (penggunaan XAMPP disarankan).
* Ekstrak seluruh *file* ZIP proyek ini ke dalam folder server lokal Anda (misalnya: `htdocs`).
* Ubah nama *file* `.env.example` menjadi `.env`, lalu pastikan variabel `database.default.database` diisi dengan `sitika`.

**2. Setup Database (Metode Import SQL)**
* Buat sebuah database kosong baru bernama `sitika` menggunakan alat seperti phpMyAdmin.
* Lakukan *import* pada *file* `database.sql` yang tersedia di direktori utama. *File* ini sudah mencakup seluruh kerangka tabel dan data *seeder* awal yang diwajibkan.

**3. Cara Menjalankan & Akun Demo**
* Buka terminal di direktori proyek dan jalankan `php spark serve` (lalu akses `http://localhost:8080`), atau Anda bisa mengaksesnya langsung melalui URL lokal XAMPP.
* Akun Teknisi: teknisi@demo.local (Password: Magang123!)
* Akun Pelapor: pelapor1@demo.local (Password: Magang123!) | pelapor2@demo.local (Password: Magang123!)

**4. Keterbatasan yang Diketahui**
* Aplikasi saat ini belum terintegrasi dengan layanan *gateway* untuk notifikasi email otomatis.
* Modul analitik data tingkat lanjut untuk dasbor belum diimplementasikan secara penuh.
