# Laporan Penyelesaian Proyek SITIKA

## Identitas
* **NIM:** [2330305030073]
* **Nama:** [Syawal Hidayat]
* **Waktu Pengerjaan:** [4 Jam]

## Fitur Wajib (Terselesaikan 100%)
- [x] **R1 (Setup & Basis Data):** Selesai. Menggunakan *file* `database.sql` (berisi tabel dan 3 akun *seeder* wajib beserta 6 tiket awal).
- [x] **R2 (Login & Logout):** Selesai. Autentikasi dengan enkripsi *password hash*, sesi dihancurkan saat *logout*.
- [x] **R3 (Dashboard):** Selesai. Menampilkan metrik tiket, filter hak akses (Pelapor/Teknisi), 5 tiket terbaru, dan *header anti-cache*.
- [x] **R4 (Buat Tiket):** Selesai. Pelapor dapat membuat tiket dengan kode urut otomatis `TKT-YYYYMMDD-NNNN`.
- [x] **R5 (Daftar & Detail Tiket):** Selesai. Menampilkan seluruh tiket (dibedakan berdasarkan *role*), serta halaman detail yang dilengkapi proteksi akses (anti-IDOR).
- [x] **R6 (Cari & Filter):** Selesai. Pencarian kata kunci dan filter *dropdown* (Kategori, Urgensi, Status) bekerja secara bersamaan menggunakan *Query Builder*.
- [x] **R7 (Proses Tiket):** Selesai. Terdapat validasi alur ketat (`OPEN` -> `IN_PROGRESS` -> `RESOLVED`) dan wajib isi catatan penyelesaian minimal 10 karakter. Perubahan tercatat di tabel `ticket_logs`.
- [x] **R8 (Interaksi JavaScript):** Selesai. Formulir pembaruan status menggunakan `fetch` (AJAX) dengan indikator *state loading*, sukses, dan penanganan *error*.
- [x] **R9 (Tampilan UI/UX):** Selesai. Antarmuka responsif menggunakan Bootstrap 5, lengkap dengan menu seluler *Offcanvas* di sisi kanan.

## Fitur Nilai Tambah (Opsional)
- [x] **REST API (10 Poin):** Selesai. Tersedia 4 *endpoint* di `/api/v1/tickets` (GET list, GET detail, POST, PATCH) yang dilindungi oleh autentikasi `X-API-KEY`.
- [ ] **Analisis Data (5 Poin):** Tidak dikerjakan.
- [ ] **Jaringan Komputer (5 Poin):** Tidak dikerjakan.