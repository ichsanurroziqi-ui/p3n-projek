# SIMKAH P3N - Sistem Pencatatan Pernikahan (PHP OOP & MySQL)

Aplikasi pencatatan pernikahan berbasis **PHP 8+ Object-Oriented Programming (OOP)** dan **MySQL (PDO)** dengan hak akses tunggal khusus **Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN**.

## Fitur & Kebijakan Data
1. **Arsitektur OOP Murni:** Memisahkan `Database` (Singleton PDO), `BaseModel` (Abstract Class), `Petugas` & `Pernikahan` (Inheritance & Polymorphism), `Auth`, `Session`, `Csrf`, dan `PernikahanRequest`.
2. **Identitas P3N Non-ASN:** Menggunakan kolom `no_registrasi` (Nomor Registrasi / SK Pengangkatan), bukan NIP PNS.
3. **Database Bersih:** Tidak berisi data pernikahan fiktif/demo sehingga siap langsung digunakan oleh petugas.

## Cara Instalasi di XAMPP & VS Code
1. Ekstrak folder `sistem-nikah` ke dalam `C:\xampp\htdocs\sistem-nikah\`.
2. Buka **XAMPP Control Panel**, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, masuk ke tab **Import**, lalu pilih berkas `database/db_nikah.sql`.
4. Buka `http://localhost/sistem-nikah/login.php` di browser.
5. Login perdana menggunakan username `p3n-admin` dan password `admin123`, lalu segera buka menu **Profil P3N** untuk menyesuaikan No. Registrasi, Nama Petugas, KUA Kecamatan, Username, dan Password.

## Pengamanan Database

- Kredensial dapat diatur melalui `.env` lokal atau environment web server: `SIMKAH_DB_HOST`, `SIMKAH_DB_PORT`, `SIMKAH_DB_NAME`, `SIMKAH_DB_USER`, dan `SIMKAH_DB_PASS`. Untuk TiDB Cloud gunakan host dan kredensial dari halaman koneksi, port `4000`, serta `SIMKAH_DB_TLS=1`. TiDB Cloud Starter/Essential mewajibkan TLS; Dedicated menyediakan CA dari console yang dapat ditetapkan melalui `SIMKAH_DB_TLS_CA`. Nilai bawaan `root` tanpa password hanya untuk XAMPP lokal.
- Buat akun MySQL khusus aplikasi dengan izin hanya pada database `db_nikah` (SELECT, INSERT, UPDATE, DELETE). Jangan gunakan akun administrator MySQL untuk aplikasi. Jalankan impor SQL sebagai administrator, lalu gunakan akun terbatas untuk koneksi aplikasi.
- Jangan commit atau mengirim kredensial. Simpan environment di konfigurasi server di luar folder publik. Detail exception koneksi hanya dicatat ke error log server, bukan ditampilkan ke pengguna.
- Apache `.htaccess` mematikan directory listing dan menolak akses langsung ke file SQL, log, serta file tersembunyi. Pastikan `AllowOverride` aktif; pada Nginx, buat aturan deny yang setara.
- Cookie sesi menggunakan HttpOnly, SameSite=Lax, strict mode, dan Secure saat HTTPS aktif.
- Ganti password awal `admin123` segera setelah login pertama. Buat backup database terenkripsi secara rutin dan batasi akses backup.

