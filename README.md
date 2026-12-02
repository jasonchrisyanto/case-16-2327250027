# Koperasi Pinjaman: Case 16 Pengajuan Peminjaman Koperasi

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Jason Chrisyanto |
| NPM | 2327250027 |
| Case | 16 : Pengajuan Peminjaman Koperasi |

## Deskripsi Aplikasi

Koperasi Sejahtera adalah aplikasi web untuk mengelola pendaftaran anggota, pengajuan pinjaman, konfirmasi pembayaran angsuran, dan pengumuman koperasi simpan pinjam. Aplikasi dibangun dengan Laravel dan MySQL, dengan satu panel untuk admin dan satu area untuk anggota.

Tujuan aplikasi:
1. Anggota dapat mendaftar dengan foto KTP, mengajukan pinjaman dengan simulasi angsuran real-time, dan mengunggah bukti transfer.
2. Admin dapat memverifikasi akun, pinjaman, dan pembayaran dari satu tempat, lengkap dengan alasan penolakan.
3. Seluruh data tersimpan di database relasional dengan 4 tabel utama, sehingga riwayat pinjaman dan angsuran mudah dilacak.

## Fitur Utama

**Pelanggan**
- [ ] Pendaftaran akun dan melihat status pendaftaran
- [ ] Login
- [ ] [Transaksi utama sesuai case]
- [ ] Melihat status transaksi
- [ ] Konfirmasi pembayaran
- [ ] Melihat pengumuman

**Admin**
- [ ] Login
- [ ] Verifikasi pendaftaran akun (terima/tolak)
- [ ] Verifikasi transaksi (terima/tolak)
- [ ] Verifikasi pembayaran (terima/tolak)
- [ ] Kelola pengumuman (tambah, ubah, hapus)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3.37 |
| Laravel | 13.45.0 |
| Database | MySQL 8.4.3, minimal 3 tabel |
| Framework CSS | Bootstrap 5.3 |
| Library tambahan | Bootstrap Icons dan SweetAlert2 |

## Struktur Database

<img width="1280" height="707" alt="image" src="https://github.com/user-attachments/assets/c1c520cf-f0d9-45ac-8be5-3ebd1e192e9e" />


## Instalasi

```bash
git clone [url-repo-ini]
cd [nama-folder]
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi database di .env
php artisan migrate --seed
php artisan serve
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@koperasi.test | password123 |
| Pelanggan | budi@koperasi.test | password123 |

## Dependensi

Aplikasi membutuhkan PHP 8.3 atau lebih baru, karena composer.json mensyaratkan ^8.3 dan composer.lock mengunci Laravel Framework v13.45.0. Tampilan memakai Bootstrap dari CDN.

PHP : Ekstensi: pdo_mysql, mbstring, openssl, fileinfo, gd, plus ekstensi standar Laravel
Composer : Memasang paket PHP
MySQL : Untuk Database menggunakan aplikasi Laragon
Git : Version control
Bootstrap : Untuk UI
Bootstrap Icons : Untuk tampilan Icon
SweetAlert2 : Untuk tampilan konfirmasi
## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| ChatGPT, Claude | ChatGPT pembuat konsep dan Claude untuk proposal | ChatGPT (https://chatgpt.com/share/6b0f7756-c364-83ec-a4ed-c2677bb99db7), 
Claude (https://claude.ai/artifact/HnHZGaKRhapV5X41dsBF4e) |

## Screenshot
<img width="1280" height="710" alt="image" src="https://github.com/user-attachments/assets/c0351d89-ac2a-4fa4-a97d-40e11d5bbc5a" />

