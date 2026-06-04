Product Requirements Document (PRD)

Project: Sistem Pantau PMB ITATS (Live Monitoring)
Tanggal: 2026-06-04
Penulis: Tim Produk

**1. Ringkasan Eksekutif**
Aplikasi "Pantau PMB" menampilkan pemantauan pendaftaran mahasiswa baru secara real-time dan laporan berkala untuk admin (superadmin, kepala jurusan, staff). Tujuan: memberi visibilitas, menganalisis tren, dan menyediakan ekspor data untuk pelaporan.

**2. Tujuan & Sasaran**
- Memberikan dashboard live untuk melihat jumlah pendaftar per jurusan dan waktu.
- Menyediakan laporan harian/bulanan yang dapat diekspor (CSV/PDF).
- Mempermudah filter dan drill-down ke detail pendaftar.
- Menyediakan akses terpisah berdasarkan peran (role-based access control).

**3. Ruang Lingkup**
In-scope:
- Tampilan tabel live (`v_tabel_pantau_live.php`) dan detail per jurusan.
- Halaman ekspor laporan (`v_export_*`).
- Fitur filter (periode, jurusan, sumber pendaftaran).
- Autorefresh untuk data live (interval configurable).
- Autentikasi admin dan otorisasi per-peran.

Out-of-scope:
- Integrasi pembayaran PMB.
- Sistem pendaftaran calon mahasiswa (hanya read-only monitoring dari sumber yang ada).

**4. Pemangku Kepentingan & Pengguna**
- Superadmin: akses penuh, konfigurasi, unduh data.
- Admin Jurusan: lihat dan ekspor data jurusannya.
- Staff Laporan: akses ke laporan dan ekspor.

Persona contoh:
- Lina (Superadmin): butuh ringkasan realtime dan laporan bulanan untuk rapat pimpinan.
- Budi (Admin Jurusan): butuh daftar calon maba per jurusan dan detail kontak.

**5. Kebutuhan Fungsional (Fungsional Requirements)**
FR1: Halaman Dashboard Live
- Menampilkan tabel dengan kolom: timestamp pendaftaran, nama calon, jurusan tujuan, status, sumber.
- Mendukung paging, sorting, pencarian.
- Autorefresh otomatis (default 30s) dan opsi pause.

FR2: Filter & Drill-down
- Filter by periode (tanggal mulai/akhir), jurusan, sumber.
- Klik baris membuka modal/detail view (`v_tabel_pantau_detail.php`).

FR3: Laporan & Ekspor
- Ekspor laporan harian/bulanan ke CSV dan PDF.
- Opsi agregasi per jurusan dan per sumber.
- Template laporan web untuk presentasi (`v_export_*`).

FR4: Autentikasi & Otorisasi
- Login admin, session management.
- Role-based access control (Superadmin, Admin Jurusan, Staff).

FR5: Konfigurasi Sistem
- Pengaturan interval autorefresh, kolom tampil, timezone.

**6. Kebutuhan Non-Fungsional**
NFR1: Performa
- Dashboard mampu menampilkan 10k row paging dengan waktu respon < 2s untuk query agregat.

NFR2: Keamanan
- Semua endpoint admin dilindungi oleh autentikasi; data sensitif tidak diekspos.
- Proteksi CSRF dan sanitasi input untuk mencegah XSS/SQL injection.

NFR3: Ketersediaan & Skalabilitas
- Sistem harus tersedia selama jam operasional kampus; mekanisme cache untuk laporan berat.

NFR4: Kepatuhan Data
- Data pribadi calon ditangani sesuai kebijakan privasi kampus.

**7. UI/UX & Alur Pengguna**
- Halaman utama: ringkasan KPI di atas (total pendaftar, pendaftar hari ini), tabel live di bawah.
- Halaman detail: modal atau halaman terpisah menampilkan `v_tabel_pantau_detail.php` dan chart (`v_tabel_pantau_detail_chart.php`).
- Ekspor: tombol "Ekspor" pada dashboard dan view detail memunculkan opsi format.

Sketsa alur:
1. Login → 2. Dashboard Live → 3. Terapkan filter → 4. Klik baris untuk detail → 5. Ekspor jika perlu

**8. Data & Integrasi**
- Sumber data: DB internal atau file JSON (`data/pmb_prev_year.json`) untuk data historis.
- Endpoint read-only yang mengumpulkan data pendaftaran aktual.
- Format ekspor: CSV (delimiter `,`), PDF via server-side rendering.

**9. Keamanan & Akses**
- Gunakan session-based auth pada backend PHP.
- Role checks sebelum menampilkan file ekspor.
- Audit log untuk aktivitas ekspor dan perubahan konfigurasi.

**10. Metrik Keberhasilan**
- Waktu respon dashboard < 2s (95th percentile).
- Ketersediaan sistem 99% selama jam operasional.
- Pengguna dapat menemukan dan mengekspor laporan dalam ≤ 3 klik.

**11. Roadmap & Rilis**
MVP (3 minggu): dashboard live dasar, filter, ekspor CSV, autentikasi sederhana.
Phase 2 (6-10 minggu): PDF export, role management UI, optimasi performa, grafik detail.

**12. Acceptance Criteria**
- Dashboard menampilkan data live dengan autorefresh dan filter.
- Ekspor CSV berfungsi dan dapat diunduh oleh role yang berwenang.
- Login dan role-based access bekerja sesuai spesifikasi.

**13. Lampiran & Referensi**
- Struktur view terkait: application/views/login_admin_new/
- Skrip frontend live: new_assets/pmb_assets/js/live_mode.js
- File data historis: data/pmb_prev_year.json
