<img width="1895" height="910" alt="image" src="https://github.com/user-attachments/assets/dd48ae6b-237b-4866-9e44-9ff58851ed1a" /># Koperasi Sejahtera: Aplikasi Pengajuan Pinjaman Koperasi

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Jason Chrisyanto |
| NPM | 2327250027 |
| Case | 16 : Pengajuan Peminjaman Koperasi |

Aplikasi web untuk mengelola **pendaftaran anggota, pengajuan pinjaman, konfirmasi pembayaran angsuran, dan pengumuman** koperasi simpan pinjam. Dibuat dengan Laravel dan MySQL.

> Proyek latihan Uji Kompetensi Web Developer (LSP), Case 16: Pengajuan Pinjaman Koperasi.

---

## Daftar Isi
1. [Fitur](#fitur)
2. [Spesifikasi & Teknologi](#spesifikasi--teknologi)
3. [Dependensi](#dependensi)
4. [Struktur Database](#struktur-database)
5. [Instalasi](#instalasi)
6. [Akun Demo](#akun-demo)
7. [Struktur Folder](#struktur-folder)
8. [Alur Aplikasi](#alur-aplikasi)
9. [Penanganan Error & Alert](#penanganan-error--alert)
10. [Keamanan](#keamanan)

---

## Fitur

### Anggota Koperasi
| Use case | Halaman / Route |
|---|---|
| Melakukan pendaftaran akun (dengan upload foto KTP) | `GET/POST /register` |
| Melihat status pendaftaran akun | `GET/POST /status-pendaftaran` dan dashboard |
| Login ke aplikasi | `GET/POST /login` |
| Mengajukan permohonan pinjaman (simulasi angsuran real-time) | `GET /anggota/pinjaman/ajukan` |
| Melihat status pengajuan pinjaman | `GET /anggota/pinjaman`, `/anggota/pinjaman/{id}` |
| Melakukan konfirmasi pembayaran (upload bukti transfer) | `GET/POST /anggota/pinjaman/{id}/bayar` |
| Melihat pengumuman (gambar + video YouTube) | `GET /pengumuman` |

### Admin
| Use case | Halaman / Route |
|---|---|
| Login ke aplikasi | `GET/POST /login` |
| Memverifikasi pendaftaran akun (terima/tolak) | `/admin/anggota` |
| Memverifikasi pengajuan pinjaman (terima/tolak) | `/admin/pinjaman` |
| Memverifikasi pembayaran (terima/tolak) | `/admin/pembayaran` |
| Mengelola pengumuman (tambah, ubah, hapus) | `/admin/pengumuman` |

### Aturan Bisnis
- Akun anggota baru berstatus **pending**. Fitur pinjaman baru aktif setelah admin menyetujui akun.
- Satu anggota hanya boleh punya **satu pinjaman aktif** (pending atau berjalan).
- Pinjaman Rp 500.000 s.d. Rp 50.000.000, tenor 3/6/12/18/24 bulan.
- Bunga **flat 1% per bulan**:
  `angsuran = ceil((pokok + pokok × 1% × tenor) / tenor)`
- Nominal pembayaran ditentukan sistem (bukan input anggota), satu pembayaran pending pada satu waktu.
- Saat seluruh angsuran diterima admin, status pinjaman otomatis berubah menjadi **Lunas**.
- Penolakan (akun/pinjaman/pembayaran) wajib disertai alasan.

---

## Spesifikasi & Teknologi

| Komponen | Teknologi |
|---|---|
| Bahasa | PHP 8.2+ |
| Framework backend | Laravel 11 / 12 |
| Database | MySQL 8 / MariaDB 10.6+ |
| Framework CSS | Bootstrap 5.3 (CDN) |
| Ikon | Bootstrap Icons 1.11 (CDN) |
| Library eksternal | SweetAlert2 11 (notifikasi toast & dialog konfirmasi) |
| Template engine | Blade |
| Version control | Git + GitHub |

---

## Dependensi

Perangkat lunak yang harus terpasang:
- PHP ≥ 8.2 dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`
- Composer ≥ 2.x
- MySQL / MariaDB (bisa dari XAMPP / Laragon)
- Git

Library dari CDN (butuh internet saat aplikasi dibuka): Bootstrap 5.3.3, Bootstrap Icons 1.11.3, SweetAlert2 11.

---

## Struktur Database

4 tabel utama (+ tabel bawaan Laravel `sessions`, `password_reset_tokens`, `cache`, `jobs`).

```
users (1) ──< loans (1) ──< payments
  │                            │
  │ (1)                        │
  └──────────< payments >──────┘
  │
  └──< announcements   (admin pembuat)
```

| Tabel | Kolom penting |
|---|---|
| **users** | id, name, email, nik (unik, 16 digit), phone, address, ktp_photo, role (`admin`/`anggota`), status (`pending`/`approved`/`rejected`), rejection_note, verified_at, password |
| **loans** | id, user_id → users, loan_code (unik), amount, tenor, interest_rate, total_payable, monthly_installment, purpose, status (`pending`/`approved`/`rejected`/`paid_off`), admin_note, verified_at |
| **payments** | id, loan_id → loans, user_id → users, installment_no, amount, payment_date, proof_image, status (`pending`/`approved`/`rejected`), admin_note, verified_at |
| **announcements** | id, user_id → users, title, content, image, video_url, is_published |

Semua foreign key memakai `ON DELETE CASCADE`.

---

## Instalasi

### 1. Buat proyek Laravel baru
```bash
composer create-project laravel/laravel koperasi
cd koperasi
```

### 2. Salin file aplikasi
Salin semua isi folder ini (`app/`, `bootstrap/`, `database/`, `public/`, `resources/`, `routes/`, `README.md`) ke folder `koperasi`, **timpa** file yang sudah ada.

> Hapus migration bawaan users jika namanya berbeda, supaya tidak ada dua migration `create_users_table`.

### 3. Atur `.env`
```env
APP_NAME="Koperasi Sejahtera"
APP_LOCALE=id
APP_DEBUG=true            # ubah ke false saat demo error page / produksi

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=koperasi
DB_USERNAME=root
DB_PASSWORD=
```
Buat database kosong bernama `koperasi` di phpMyAdmin atau lewat terminal:
```sql
CREATE DATABASE koperasi;
```

### 4. Migrasi, seeder, dan storage
```bash
php artisan key:generate          # bila APP_KEY masih kosong
php artisan migrate:fresh --seed  # buat tabel + data demo
php artisan storage:link          # supaya file upload bisa diakses dari browser
```

### 5. (Opsional) Video profil
Taruh file video `.mp4` di `public/videos/profil-koperasi.mp4` untuk diputar di halaman beranda.

### 6. Jalankan
```bash
php artisan serve
```
Buka http://127.0.0.1:8000

---

## Akun Demo

Password semua akun: **`password123`**

| Role | Email | Status |
|---|---|---|
| Admin | admin@koperasi.test | - |
| Anggota | budi@koperasi.test | Disetujui, punya pinjaman berjalan |
| Anggota | siti@koperasi.test | Menunggu verifikasi |
| Anggota | andi@koperasi.test | Ditolak |

---

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php            # register, login, logout, cek status
│   │   ├── DashboardController.php       # dashboard admin & anggota
│   │   ├── AnnouncementController.php    # lihat pengumuman
│   │   ├── Member/
│   │   │   ├── LoanController.php        # ajukan & lihat pinjaman
│   │   │   └── PaymentController.php     # konfirmasi pembayaran
│   │   └── Admin/
│   │       ├── MemberController.php      # verifikasi akun
│   │       ├── LoanController.php        # verifikasi pinjaman
│   │       ├── PaymentController.php     # verifikasi pembayaran
│   │       └── AnnouncementController.php# CRUD pengumuman
│   └── Middleware/
│       ├── RoleMiddleware.php            # otorisasi role
│       └── EnsureMemberApproved.php      # anggota harus disetujui
├── Models/  User, Loan, Payment, Announcement
└── Providers/AppServiceProvider.php      # pagination Bootstrap + @rupiah
bootstrap/app.php                         # alias middleware + exception handler
database/migrations/                      # 4 tabel
database/seeders/DatabaseSeeder.php       # data demo
resources/views/
├── layouts/app.blade.php                 # layout utama + SweetAlert
├── partials/                             # alert, badge, form verifikasi, tab
├── auth/  dashboard/  member/  admin/  announcements/
└── errors/                               # 403, 404, 419, 429, 500, 503, database
routes/web.php
```

---

## Alur Aplikasi

```
Anggota daftar ──► [pending] ──Admin──► [approved] ──► Ajukan pinjaman ──► [pending]
                                └─────► [rejected]                           │
                                                          Admin terima ◄─────┤
                                                               │             └─► [rejected]
                                                               ▼
                                              [approved / berjalan]
                                                               │
                              Anggota upload bukti bayar ──► payment [pending]
                                                               │
                                       Admin terima ──► angsuran +1 ──► semua lunas? ──► [paid_off]
```

---

## Penanganan Error & Alert

| Kondisi | Tampilan |
|---|---|
| Aksi berhasil / gagal | Toast **SweetAlert2** di pojok kanan atas |
| Input tidak valid | Alert Bootstrap berisi daftar error + field merah |
| Aksi penting (hapus, terima, tolak) | Dialog konfirmasi SweetAlert2 |
| File upload > 2 MB | Alert SweetAlert2 sebelum form dikirim |
| Koneksi internet terputus | Alert SweetAlert2 (event `offline`) |
| Akses tanpa hak (403), data tidak ada (404), sesi habis (419), terlalu banyak percobaan (429), server error (500) | Halaman error custom di `resources/views/errors` |
| Database/MySQL mati (saat `APP_DEBUG=false`) | Halaman `errors/database` |
| Semua exception | Dicatat ke `storage/logs/alert.log` (URL, user, file & baris) |

Cara mendemokan: matikan MySQL di XAMPP, set `APP_DEBUG=false`, lalu buka halaman mana pun.

---

## Keamanan

- **Autentikasi** memakai `Auth::attempt`, password di-hash bcrypt (cast `hashed`), session di-regenerate setelah login.
- **Otorisasi** lewat middleware `role:admin`, `role:anggota`, `approved`, dan pengecekan kepemilikan data (anggota tidak bisa membuka pinjaman orang lain → 403).
- **CSRF token** di setiap form (`@csrf`).
- **Rate limiting** `throttle:5,1` pada login, register, dan cek status.
- **Validasi** server-side untuk semua input, termasuk tipe & ukuran file.
- **Anti XSS**: output Blade `{{ }}` otomatis di-escape.
- **Anti SQL injection**: Eloquent/Query Builder memakai prepared statement.
- **Mass assignment** dibatasi dengan `$fillable`.
- Cek status pendaftaran membutuhkan **email + NIK** dan dikirim via POST.

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| ChatGPT dan Claude | ChatGPT pembuat konsep dan Claude untuk proses pembuatan aplikasi seperti migratiion, seeder, dan dokumen | ChatGPT (https://chatgpt.com/share/6b0f7756-c364-83ec-a4ed-c2677bb99db7) Claude (https://claude.ai/share/4cb84d53-9a15-4c77-bff7-fa904bb721e2) |

## Screenshot
<img width="1895" height="910" alt="image" src="https://github.com/user-attachments/assets/86afd67b-e38c-4907-9ea6-6080ca3f9577" />
<img width="1917" height="903" alt="image" src="https://github.com/user-attachments/assets/c4b9296e-b479-4b34-a35c-dea4bb2b15a7" />
<img width="1917" height="906" alt="image" src="https://github.com/user-attachments/assets/23be28ef-42da-4374-932b-c6d049961d6f" />

