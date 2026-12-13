# Traceability Kebutuhan DesaWisata Digital

| Kebutuhan | Implementasi pada proyek | Bukti uji yang perlu disimpan |
|---|---|---|
| FR-01 Registrasi homestay | `HomestayController`, `Homestay` dan halaman Data Homestay | Tambah, ubah, nonaktifkan; cek kepemilikan dan kecamatan |
| FR-02 Reservasi | `ReservationController`, `Reservation` | Buat reservasi online dan cek kode/QR |
| FR-03 Estimasi/realisasi pengunjung | `estimated_visitors`, `actual_visitors` | Catat estimasi dan aktual, bandingkan laporan |
| FR-04 Kapasitas dan peringatan | `ReservationCapacity` memeriksa kamar serta jumlah tamu per hari yang overlap | Uji kamar bentrok dan kapasitas lintas kamar |
| FR-05 Tarif dan riwayat | `TariffController`, `TariffHistory` | Uji batas tarif dan histori perubahan |
| FR-06 Monitoring pembayaran | `PaymentController`, `SendPaymentReminders` | Uji pending/paid/rejected, jatuh tempo, SMTP dan scheduler |
| FR-07 QR | Token unik homestay/reservasi dan QR pada daftar data | Pindai QR dengan ponsel dan buka halaman verifikasi |
| FR-08 Akses agen | Role middleware, filter `agent_id`, pembatasan kecamatan | Uji akses lintas kecamatan dan reservasi agen lain |
| FR-09 Dashboard | `DashboardController`, dashboard, MOV Pilot | Simpan data MOV aktual dan verifikasi dashboard |
| FR-10 Portal verifikasi | Route publik verifikasi homestay/reservasi | Pastikan data pribadi tamu tidak tampil |
| FR-11 Audit trail | `AuditLog` pada perubahan penting | Periksa log create/update/status/pembayaran/sinkronisasi |
| NFR-01 Offline 72 jam | PWA service worker, fallback offline, IndexedDB queue | Uji putus jaringan selama 72 jam pada perangkat target |
| NFR-02 Sinkronisasi ≥98% | UUID idempotency, validasi server, conflict status, `offline_sync_events` | Rekonsiliasi jumlah record terkirim/berhasil/konflik |
| NFR-03 Android 8+, data rendah | PWA ringan, shell cache dan IndexedDB | Uji pada perangkat minimum dan ukur pemakaian data |
| NFR-04 ≤3 langkah | Wizard reservasi 3 langkah dan form offline sederhana | Uji tugas dengan pengelola dan catat waktu/langkah |
| NFR-05 Keamanan/privasi | Role middleware, rate limit login, CSRF, HTTPS deployment, password hash, enkripsi kolom nama/telepon tamu | Uji otorisasi, konfigurasi TLS, audit keamanan dan kontrol akses DB |
| NFR-06 Uptime ≥99% | Health endpoint `/up` | Pantau uptime pada jam layanan selama periode pilot |
| NFR-07 Audit/backup | Audit log dan script backup/restore | Backup harian dan uji restore staging |
| NFR-08 2.400 homestay | Indeks query pada tabel operasional | Load test dengan dataset mendekati 2.400 homestay dan transaksi puncak |
| NFR-09 Parallel run/rollback | Runbook pada README | Simulasi proses lama, rekonsiliasi, rollback, dan persetujuan cutover |

## Batas implementasi yang perlu dipahami

- Aplikasi offline menyimpan reservasi baru di perangkat. Status pembayaran, perubahan status, dan dashboard membutuhkan koneksi.
- Konflik saat sinkronisasi tidak dipaksakan masuk; record diberi status konflik agar petugas memeriksa dan memasukkan ulang setelah koreksi.
- Target 72 jam, ≥98%, ≥99%, dan 2.400 homestay merupakan acceptance/performance target yang wajib dibuktikan melalui pengujian lapangan, bukan klaim otomatis dari kode.
- FR-12, FR-13, dan FR-14 tidak dibangun karena dinyatakan Won't pada fase proyek ini.
