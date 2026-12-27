# Voting Name A'35

Aplikasi pemungutan suara nama angkatan berbasis PHP + MySQL (XAMPP), dengan integrasi opsional Google Sheets melalui Google Apps Script.

## Fitur
- Login siswa menggunakan **Nama Lengkap + Kelas**. Identitas dibuat otomatis saat pertama kali siswa masuk; import daftar siswa bersifat opsional.
- Satu akun siswa hanya dapat memberikan satu suara.
- Daftar kandidat/nama angkatan beserta deskripsi.
- Admin: dashboard ringkas, kandidat, status voting, hasil dan rekap. Import peserta tersedia langsung di dashboard tanpa menampilkan daftar siswa.
- Import Excel `.xlsx` / `.xls` menggunakan PhpSpreadsheet, serta CSV.
- Pembuatan PIN siswa terpisah, dapat dibuat massal dan diekspor CSV. PIN tidak dipakai untuk login pada mode login Nama + Kelas.
- Pengaturan integrasi Google Apps Script untuk mengirim rekap suara ke Google Sheets.

## Kebutuhan
- XAMPP dengan PHP 8.1+ dan MySQL/MariaDB.
- Composer (hanya untuk memasang PhpSpreadsheet agar import `.xlsx` aktif).
- Browser modern.

## Instalasi XAMPP
1. Ekstrak folder `voting_name_a35` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`, buat database `voting_name_a35`, lalu import `database/voting_name_a35.sql`.
4. Pastikan konfigurasi `config/database.php` sesuai instalasi MySQL Anda. Default XAMPP: user `root`, password kosong.
5. Buka terminal/CMD pada folder proyek, jalankan:
   ```bash
   composer install
   ```
   Ini memasang PhpSpreadsheet untuk membaca Excel. Tanpa Composer, import CSV tetap tersedia.
6. Buka `http://localhost/voting_name_a35/`.

## Akun admin awal
- Username: `admin`
- Password: `panitiaseehatselalu`

Password awal admin telah diubah menjadi `panitiaseehatselalu`. Pada halaman login admin tersedia tombol **Lihat/Sembunyikan** untuk memeriksa ketikan password.

**Penting untuk database yang sudah terpasang:** agar password baru berlaku pada database lama, buka phpMyAdmin → database `voting_name_a35` → tab SQL, lalu jalankan perintah berikut satu kali:
```sql
UPDATE admins SET password_hash = '$2y$12$e/JgukIZSTjMIh2UoS1sp.1k7qTCXKVy/SKtQdypR8CIYMFDEs03y' WHERE username = 'admin';
```
Untuk instalasi database baru, hash password baru sudah dimasukkan ke file SQL. Untuk membuat hash password lain, jalankan:
```bash
php -r "echo password_hash('PASSWORD_BARU', PASSWORD_DEFAULT), PHP_EOL;"
```
Lalu update kolom `password_hash` pada tabel `admins`.

## Penggunaan
1. Login admin di `/admin/login.php`.
2. Tambahkan kandidat melalui menu Kandidat.
3. Import peserta di Dashboard bersifat **opsional**. Jika tidak memiliki daftar siswa, lewati langkah ini.
4. Atur status voting menjadi **Dibuka**.
5. Siswa membuka halaman utama, mengisi nama lengkap dan kelas, lalu memilih satu kandidat. Identitas akan dibuat otomatis.
6. Setelah suara berhasil dikirim, kombinasi nama + kelas tersebut tidak dapat digunakan untuk voting kedua kali.
7. Hasil voting hanya terlihat oleh admin. Tutup voting untuk menghentikan suara baru.

## Google Apps Script (opsional)
1. Buat Google Spreadsheet baru.
2. Buka Extensions → Apps Script.
3. Salin isi `google-apps-script/Code.gs`.
4. Pada Apps Script, isi `SHARED_SECRET` dengan secret acak yang sama dengan `GOOGLE_SCRIPT_SECRET` di `config/app.php`.
5. Deploy → New deployment → Web app. Execute as: Me. Who has access: Anyone (endpoint hanya menerima request bertanda secret).
6. Salin URL deployment `/exec`, lalu masukkan ke menu **Integrasi** pada admin.
7. Gunakan tombol **Kirim rekap ke Google Sheets**. Apps Script akan membuat/memperbarui sheet `Rekap Voting` dan `Detail Kandidat`.

## Format data Excel
| Nama Lengkap | Kelas |
|---|---|
| Ahmad Fulan | XII DKV 1 |
| Siti Aminah | XII DKV 2 |

- Sistem menggunakan kombinasi nama lengkap + kelas sebagai identitas pemilih.
- Identitas baru otomatis dibuat saat pertama kali siswa masuk, sehingga import tidak wajib.
- Identitas yang sudah memiliki suara akan ditolak jika mencoba masuk kembali.
- Import tetap tersedia bila admin ingin mendaftarkan data lebih awal. PIN bersifat opsional dan tidak digunakan untuk login pada mode ini.

## Catatan keamanan dan penggunaan
- Ganti password admin dan `APP_KEY` / `GOOGLE_SCRIPT_SECRET` sebelum digunakan.
- Gunakan HTTPS jika dipasang di server publik.
- Untuk pemilihan sungguhan, jangan bagikan akun admin.
- Sistem ini memakai nama + kelas tanpa verifikasi tambahan. Pembatasan satu suara hanya berlaku untuk kombinasi nama + kelas yang sama; sistem tidak dapat membuktikan bahwa orang yang mengetik identitas adalah pemilik nama tersebut. Seseorang dapat mencoba menggunakan identitas orang lain. Untuk pemilihan yang perlu verifikasi kuat, gunakan kode unik/PIN yang dibagikan langsung kepada masing-masing siswa atau verifikasi manual.
- Jangan menghapus siswa yang sudah memilih sebelum rekap selesai.
- Backup database sebelum mengubah data.

### Mengganti password admin

Setelah login, klik menu **Ganti Password** pada navigasi admin. Masukkan password lama, password baru (minimal 8 karakter), lalu konfirmasi password baru. Password disimpan menggunakan `password_hash()` dan tidak perlu mengubah database secara manual.
