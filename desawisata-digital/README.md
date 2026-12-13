# DesaWisata Digital

Aplikasi manajemen homestay dan reservasi berbasis Laravel 12 dengan dukungan PWA/offline-first.

## Ruang lingkup

- FR-01 registrasi dan pengelolaan data homestay.
- FR-02 pencatatan reservasi, tamu, tanggal, kamar, tarif, dan agen.
- FR-03 estimasi serta realisasi pengunjung.
- FR-04 validasi kamar dan kapasitas total pada periode yang bertumpang tindih.
- FR-05 tarif resmi, dasar penetapan, dan riwayat perubahan.
- FR-06 monitoring status, umur tagihan, dan pengingat pembayaran.
- FR-07 QR verifikasi homestay dan reservasi.
- FR-08 akses agen dibatasi berdasarkan kecamatan dan reservasi milik agen.
- FR-09 dashboard operasional dan pengukuran MOV pilot.
- FR-10 halaman publik untuk verifikasi QR tanpa menampilkan data pribadi tamu.
- FR-11 audit trail.
- FR-12 prediksi kunjungan, FR-13 marketplace, dan FR-14 payment gateway otomatis tetap di luar ruang lingkup sesuai keputusan MoSCoW.

## Kebutuhan sistem

- PHP 8.2 atau lebih baru dan ekstensi Laravel yang diperlukan (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `dom`, `ctype`, `json`, `fileinfo`, `curl`).
- MySQL 8.0+ atau MariaDB yang kompatibel.
- Composer 2.
- HTTPS wajib untuk instalasi PWA di perangkat produksi. Browser modern pada Android 8+ disarankan.

## Instalasi lokal

1. Ekstrak proyek dan buka terminal pada folder proyek.
2. Salin `.env.example` menjadi `.env`.
3. Buat database MySQL bernama `desawisata_digital`, lalu isi kredensial database pada `.env`.
4. Jalankan:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan serve
   ```

5. Buka `http://127.0.0.1:8000`.

Akun administrator awal:

- Username: `admin`
- Password: `DesaWisata123!`

**Segera ganti password administrator setelah login pertama.** Akun ini hanya untuk instalasi awal, jangan digunakan sebagai akun bersama.

## Peran pengguna

| Peran | Hak akses utama |
|---|---|
| Admin | Seluruh modul, akun, audit, MOV, konfigurasi operasional |
| Pengelola | Homestay milik sendiri, reservasi, pemantauan pembayaran miliknya |
| Pendamping | Data dan reservasi dalam kecamatan yang ditugaskan |
| Agen | Membuat reservasi dalam kecamatan yang ditugaskan dan melihat reservasi miliknya |
| Petugas Mutu | Inspeksi homestay di kecamatan yang ditugaskan |
| Keuangan | Pembayaran, status tagihan, dan audit |

Buat akun tambahan melalui menu **Manajemen Pengguna**. Kecamatan wajib diisi untuk Pengelola, Pendamping, Agen, dan Petugas Mutu.

## Cara kerja offline

1. Login saat perangkat terhubung ke internet.
2. Buka dashboard dan halaman reservasi setidaknya sekali agar service worker, aset aplikasi, daftar homestay, tarif, dan token sinkronisasi tersimpan pada perangkat.
3. Instal aplikasi dari menu browser (Install app / Add to Home Screen) saat tersedia.
4. Jika internet terputus, buka aplikasi. Navigasi yang gagal akan diarahkan ke halaman **Mode Offline**.
5. Catat reservasi. Data masuk ke antrean IndexedDB pada perangkat dan diberi ID UUID agar pengiriman ulang tidak membuat reservasi ganda.
6. Saat internet kembali, aplikasi mengirim antrean ke server. Server memvalidasi ulang hak akses, tarif, ketersediaan kamar, dan kapasitas. Konflik ditandai dan tidak otomatis dipaksakan masuk.
7. Jika sesi login telah kedaluwarsa, sambungkan perangkat, login kembali, lalu buka aplikasi agar antrean dikirim ulang.

Offline mode menyimpan reservasi baru secara lokal. Perubahan status, pembayaran, dan laporan tetap membutuhkan koneksi. Data offline bergantung pada browser/perangkat; gunakan perangkat dengan kunci layar dan jangan menghapus data situs sebelum antrean selesai disinkronkan. Penyimpanan lokal tidak menggantikan backup server.

Target NFR-01 (72 jam) dan NFR-02 (≥98%) harus diuji pada perangkat pilot dengan simulasi pemutusan jaringan selama 72 jam, kemudian rekonsiliasi hasil. Angka dashboard sinkronisasi merupakan hasil record yang tercatat di aplikasi, bukan bukti pengujian jaringan 72 jam.

## Pengingat pembayaran

Command `payments:send-reminders` mencari tagihan pending yang jatuh tempo dalam tiga hari atau sudah terlambat. Pengingat dikirim melalui email jika email pengelola tersedia; jika tidak, catatan pengingat disimpan di database. Atur scheduler Laravel di server:

```cron
* * * * * cd /path/ke/desawisata-digital && php artisan schedule:run >> /dev/null 2>&1
```

Konfigurasikan SMTP produksi pada `.env` untuk pengiriman email nyata. `MAIL_MAILER=log` hanya menulis email ke log aplikasi.

## Backup dan pemulihan

Atur variabel database dari `.env`, lalu jadwalkan backup harian:

```cron
0 1 * * * cd /path/ke/desawisata-digital && bash scripts/backup.sh
```

Backup disimpan di `storage/backups` dan file lebih lama dari 14 hari dihapus. Salin backup secara berkala ke lokasi terpisah/terenkripsi. Uji pemulihan pada database staging, bukan langsung pada database produksi:

```bash
bash scripts/restore.sh storage/backups/nama-backup.sql.gz
```

Script restore akan meminta konfirmasi karena database tujuan akan ditimpa.

## Deployment produksi

1. Siapkan server PHP 8.2+, MySQL, Composer, domain, dan HTTPS.
2. Upload source code tanpa `.env`, `vendor`, atau cache hasil build lokal.
3. Jalankan `composer install`.
4. Buat `.env` dari `.env.example`, isi APP_URL, APP_KEY baru, database, SMTP, dan set `APP_DEBUG=false`.
5. Jalankan `php artisan migrate --force --seed`.
6. Arahkan document root web server ke folder `public/`, bukan root proyek.
7. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh user web server.
8. Jalankan `php artisan optimize` dan pastikan `/up` menghasilkan HTTP 200.
9. Aktifkan cron scheduler dan backup harian.
10. Uji HTTPS, login per role, reservasi online, putus-sambung internet, antrean offline, konflik, pengingat email, audit, dan restore backup sebelum go-live.

Jangan commit `.env`, password, APP_KEY, dump database berisi data pribadi, atau backup ke repositori publik. Simpan cadangan APP_KEY secara aman karena kolom nama dan nomor telepon tamu dienkripsi menggunakan key tersebut; kehilangan atau mengganti APP_KEY tanpa prosedur re-enkripsi akan membuat data lama tidak dapat dibaca.

## Parallel run dan rollback

Selama pilot, proses lama (spreadsheet/WhatsApp) tetap menjadi pembanding dan sumber fallback sampai Gate penerimaan disetujui. Tetapkan cut-off dan penanggung jawab rekonsiliasi harian. Jika ada defect kritis, hentikan input baru ke aplikasi, lanjutkan pencatatan pada proses lama, ekspor data transaksi aplikasi, perbaiki di staging, lakukan rekonsiliasi, lalu ulangi UAT sebelum cutover. Jangan melakukan rollback database produksi tanpa backup dan persetujuan penanggung jawab data.

## Pengujian

Jalankan:

```bash
composer require --dev phpunit/phpunit:^11.5
php artisan test
php artisan route:list
php artisan migrate:status
```

Jika hanya ingin menjalankan aplikasi, PHPUnit tidak wajib. Instal PHPUnit sebagai dependency development seperti perintah di atas sebelum menjalankan `php artisan test`. Pengujian penerimaan minimal:

- Login benar/salah, akun nonaktif, dan pembatasan akses semua role.
- Pengelola hanya melihat homestay miliknya; agen hanya melihat reservasi yang dibuatnya dan tidak dapat membuat reservasi lintas kecamatan.
- Kamar bentrok ditolak; total tamu lintas kamar pada tanggal tumpang tindih tidak boleh melewati kapasitas.
- Tarif di luar rentang ditolak dan perubahan tarif masuk riwayat.
- Pembayaran pending/paid/rejected, tagihan terlambat, dan pengingat email.
- QR homestay/reservasi tidak menampilkan nama atau nomor telepon tamu.
- Audit log tercatat untuk perubahan penting.
- PWA diuji dengan internet dimatikan, browser ditutup/dibuka kembali, lalu sinkronisasi dan konflik diuji.
- Backup dipulihkan ke staging dan data hasil restore diverifikasi.

Target uptime ≥99%, kapasitas 2.400 homestay, dan tingkat sinkronisasi ≥98% memerlukan uji beban, pemantauan server, dan hasil pilot. Jangan menyatakan target tersebut tercapai sebelum ada bukti pengukuran.

## MOV pilot

Menu **MOV Pilot** menyimpan nilai aktual M1–M5 dari pengukuran lapangan. Target yang digunakan:

- M1 selisih catatan ≤5%.
- M2 median pembayaran ≤5 hari.
- M3 ketidakpatuhan ≤10%.
- M4 penggunaan mandiri ≥80%.
- M5 biaya per transaksi ≤95% baseline.

Isi hanya data hasil pengukuran aktual beserta catatan/sumbernya.
