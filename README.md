# PMB ITATS Pantau Only

Repository ini adalah subset dari aplikasi PMB ITATS yang hanya memuat fitur Tabel Pemantau dan Live Mode.

## Isi repo

- Controller `Tabel_pantau`
- Model pendukung `User`, `M_jurusan`, dan `M_daftar_calon_maba`
- View tabel pantau, detail, chart, export, dan live mode
- Asset live mode di `new_assets/pmb_assets`
- Data pelengkap `application/data/pmb_prev_year.json`

## Kebutuhan

- PHP 7.4 atau 8.x
- Web server: Apache/Nginx
- MySQL/MariaDB
- Ekstensi PHP: `mysqli`, `mbstring`, `json`, `curl`, `gd`, `zip`, `fileinfo`
- Composer, jika ingin memasang dependensi dari `composer.json` pada repo induk

## Cara menjalankan

1. Letakkan repo ini di root web server.
2. Sesuaikan `base_url` dan konfigurasi database di aplikasi CodeIgniter.
3. Pastikan asset di `new_assets/pmb_assets` bisa diakses.
4. Buka menu `Tabel Pemantauan` atau endpoint `administrator/tabel_pantau/live_mode`.

## Cara menggabungkan kembali ke repo PMB secara manual

Jika Anda ingin memindahkan hasil repo ini ke repo PMB utama tanpa merge git, lakukan copy file dengan struktur folder yang sama. Intinya, file sumber dari repo subset harus ditaruh ke path yang sama di repo PMB utama.

### 1. File controller

Copy:

- `application/controllers/administrator/Tabel_pantau.php`

Taruh di:

- `pmb_itats/application/controllers/administrator/Tabel_pantau.php`

Jika folder `administrator` belum ada, buat dulu.

### 2. File model

Copy:

- `application/models/User.php`
- `application/models/M_jurusan.php`
- `application/models/M_daftar_calon_maba.php`

Taruh di:

- `pmb_itats/application/models/User.php`
- `pmb_itats/application/models/M_jurusan.php`
- `pmb_itats/application/models/M_daftar_calon_maba.php`

### 3. File view utama tabel pantau

Copy:

- `application/views/login_admin_new/v_tabel_pantau.php`
- `application/views/login_admin_new/v_tabel_pantau_live.php`
- `application/views/login_admin_new/v_tabel_pantau_detail.php`
- `application/views/login_admin_new/v_tabel_pantau_detail_chart.php`
- `application/views/login_admin_new/v_export_department_webreport.php`
- `application/views/login_admin_new/v_export_monthly_webreport.php`
- `application/views/login_admin_new/v_export_detail_department_table_pantau.php`

Taruh di:

- `pmb_itats/application/views/login_admin_new/`

### 4. File partial tampilan

Copy:

- `application/views/login_admin_new/_partials/head.php`
- `application/views/login_admin_new/_partials/header.php`
- `application/views/login_admin_new/_partials/topbar.php`
- `application/views/login_admin_new/_partials/topbar-superadmin.php`
- `application/views/login_admin_new/_partials/footer.php`
- `application/views/login_admin_new/_partials/script.php`

Taruh di:

- `pmb_itats/application/views/login_admin_new/_partials/`

### 5. File data pelengkap

Copy:

- `application/data/pmb_prev_year.json`

Taruh di:

- `pmb_itats/application/data/pmb_prev_year.json`

### 6. Asset live mode

Copy:

- `new_assets/pmb_assets/css/live_mode.css`
- `new_assets/pmb_assets/js/live_mode.js`
- `new_assets/pmb_assets/img/Logo-PMB-1.png`
- `new_assets/pmb_assets/img/Logo-PMB-2.png`

Taruh di:

- `pmb_itats/new_assets/pmb_assets/css/live_mode.css`
- `pmb_itats/new_assets/pmb_assets/js/live_mode.js`
- `pmb_itats/new_assets/pmb_assets/img/Logo-PMB-1.png`
- `pmb_itats/new_assets/pmb_assets/img/Logo-PMB-2.png`

### 7. Urutan copy yang disarankan

1. Copy controller dan model dulu.
2. Copy view dan partial berikutnya.
3. Copy `pmb_prev_year.json`.
4. Copy asset `css`, `js`, dan `img` terakhir.
5. Jalankan `git status` di repo PMB utama untuk memastikan file sudah masuk.
6. Commit di repo PMB utama.

### 8. Kalau mau pakai git merge

Kalau repo subset ini sudah dijadikan remote, Anda bisa merge ke repo PMB utama seperti ini:

```bash
git remote add pantau-only <url-repo-subset>
git fetch pantau-only
git checkout main
git merge pantau-only/main
```

Kalau ada conflict, biasanya yang bentrok adalah file view atau partial. Selesaikan conflict lalu commit.

## Catatan

Repo ini tidak ditujukan sebagai pengganti penuh repo PMB utama. Fungsinya hanya untuk memisahkan area kode tabel pantau dan live mode agar lebih mudah di-maintain dan dipush secara selektif.
