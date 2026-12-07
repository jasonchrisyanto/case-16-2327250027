# Panduan Latihan Uji Kompetensi: Case 16 Pengajuan Pinjaman Koperasi

Proyek ini adalah **referensi untuk belajar**. Waktu ujian asli cuma 10 jam dan asesor akan bertanya soal kode selama 30 menit. Karena itu, cara terbaik memakainya adalah **membangun ulang sendiri dari nol**, lalu mencocokkan hasilnya dengan referensi ini kalau mentok.

---

## 1. Cara Belajar yang Disarankan

1. **Hari 1: Pahami.** Jalankan aplikasi ini, coba semua use case sebagai admin dan anggota. Baca kode per fitur, ikuti alurnya: route → middleware → controller → model → view.
2. **Hari 2: Bangun ulang tanpa melihat.** Buat proyek Laravel baru dan kerjakan sesuai timeline 10 jam di bawah. Lihat referensi hanya kalau benar-benar buntu.
3. **Hari 3: Latihan demo.** Ikuti skrip demo 10 menit dan jawab daftar pertanyaan asesor dengan kata-kata sendiri.

---

## 2. Timeline 10 Jam (saat ujian)

| Jam | Pekerjaan | Commit Git |
|---|---|---|
| 0:00 – 0:30 | `composer create-project`, buat repo GitHub, atur `.env`, buat database | `init: setup project laravel` |
| 0:30 – 1:30 | Migrasi 4 tabel + model + relasi + seeder | `feat: database schema & seeder` |
| 1:30 – 2:30 | Layout Bootstrap, register (upload KTP), login, logout | `feat: autentikasi` |
| 2:30 – 3:00 | Middleware role & approved, routing per role | `feat: otorisasi role` |
| 3:00 – 4:30 | Admin verifikasi akun + anggota ajukan & lihat pinjaman | `feat: pengajuan pinjaman` |
| 4:30 – 5:30 | Admin verifikasi pinjaman | `feat: verifikasi pinjaman` |
| 5:30 – 7:00 | Konfirmasi pembayaran + verifikasi + status lunas | `feat: pembayaran` |
| 7:00 – 8:00 | CRUD pengumuman (gambar + video) | `feat: crud pengumuman` |
| 8:00 – 8:45 | Alert (SweetAlert, error pages, log), cek status pendaftaran | `feat: alert & error handling` |
| 8:45 – 9:30 | Dashboard, rapikan tampilan, uji semua alur | `fix: ...` |
| 9:30 – 10:00 | README.md, push final | `docs: readme` |

> **Commit sedikit-sedikit.** Riwayat commit yang rapi adalah bukti manajemen proyek (unit M.702090.001.01).

---

## 3. Skrip Demo (maksimal 10 menit)

1. **(1 menit) Pembukaan.** Sebutkan studi kasus, framework (Laravel), database (MySQL, 4 tabel), CSS (Bootstrap 5), library (SweetAlert2).
2. **(1 menit) Database.** Buka phpMyAdmin, tunjukkan 4 tabel dan relasinya (foreign key). Tunjukkan file migration.
3. **(3 menit) Alur anggota.** Daftar akun baru + upload KTP → cek status (pending) → login sebagai admin, terima → login anggota, ajukan pinjaman (tunjukkan simulasi angsuran).
4. **(2 menit) Alur admin.** Verifikasi pinjaman → anggota upload bukti bayar → admin terima → progress angsuran bertambah.
5. **(1 menit) CRUD pengumuman.** Tambah dengan gambar + link YouTube, ubah, hapus (tunjukkan dialog konfirmasi).
6. **(1 menit) Alert & keamanan.** Buka URL admin sebagai anggota (403), input salah (validasi), matikan MySQL (halaman error database), tunjukkan `storage/logs/alert.log`.
7. **(1 menit) GitHub.** Tunjukkan repo, riwayat commit, README.

---

## 4. Prediksi Pertanyaan Asesor (latih jawab dengan kata-kata sendiri)

### Framework & Arsitektur
**Kenapa memakai Laravel?**
Ada fitur bawaan untuk routing, ORM Eloquent, migration, validasi, autentikasi, CSRF, dan Blade. Pola MVC membuat kode terstruktur, dan dokumentasi serta komunitasnya besar.

**Jelaskan MVC di aplikasi ini.**
Model: `app/Models` (User, Loan, Payment, Announcement) mewakili tabel dan relasi. View: `resources/views` (Blade). Controller: `app/Http/Controllers`, yang menerima request, memanggil model, lalu mengembalikan view.

**Apa itu migration dan seeder?**
Migration = version control untuk struktur database (bisa dijalankan ulang di komputer lain). Seeder = mengisi data awal/contoh.

**Apa itu middleware?**
Lapisan penyaring request sebelum masuk controller. Contoh: `auth` (harus login), `role:admin` (harus admin), `approved` (akun harus disetujui), `throttle` (batasi percobaan).

### Database & SQL
**Relasi antartabel?**
User hasMany Loan, Loan hasMany Payment, User hasMany Announcement. Foreign key dengan `cascadeOnDelete`.

**Tunjukkan query SQL yang dihasilkan Eloquent.**
`Loan::where('status','pending')->count()` → `SELECT COUNT(*) FROM loans WHERE status = 'pending'`. Bisa dicek dengan `->toSql()` atau Laravel Debugbar.

**Kenapa pakai DB::transaction di verifikasi pembayaran?**
Update status pembayaran dan update status pinjaman menjadi lunas harus berhasil bersamaan. Kalau salah satu gagal, semuanya di-rollback supaya data tidak setengah jadi.

**Apa itu N+1 query, dan bagaimana mencegahnya?**
Query berulang di dalam loop. Dicegah dengan eager loading: `Loan::with('user')`.

### Autentikasi & Otorisasi
**Beda autentikasi dan otorisasi?**
Autentikasi = memastikan siapa penggunanya (login). Otorisasi = menentukan apa yang boleh dilakukan (role admin/anggota).

**Bagaimana password disimpan?**
Di-hash bcrypt lewat cast `'password' => 'hashed'` di model User. Tidak bisa dikembalikan ke teks asli.

**Bagaimana mencegah anggota melihat pinjaman orang lain?**
Di controller dicek `$loan->user_id === auth()->id()`, kalau tidak sama → `abort(403)`.

### Keamanan
**Apa itu CSRF dan bagaimana dicegah?** Serangan yang memaksa user mengirim request tanpa sadar. Dicegah dengan token `@csrf` di setiap form.
**XSS?** `{{ }}` di Blade otomatis meng-escape HTML. Untuk isi pengumuman dipakai `nl2br(e(...))`.
**SQL Injection?** Eloquent memakai prepared statement/parameter binding.
**Brute force login?** `throttle:5,1` = maksimal 5 percobaan per menit.

### Algoritma
**Jelaskan perhitungan angsuran.**
Bunga flat: total bunga = pokok × 1% × tenor; total = pokok + bunga; angsuran = total ÷ tenor dibulatkan ke atas. Contoh: 5.000.000 selama 6 bulan → bunga 300.000 → total 5.300.000 → angsuran 883.334.
**Kenapa dihitung ulang di server padahal sudah ada di JavaScript?** Nilai dari browser bisa dimanipulasi. Server adalah sumber kebenaran.

### Alert & Debugging
**Bagaimana aplikasi memberi tahu kalau bermasalah?** Toast SweetAlert untuk hasil aksi, alert validasi, halaman error custom (403/404/419/429/500), halaman khusus database mati, dan log ke `storage/logs/alert.log` lewat exception handler di `bootstrap/app.php`.
**Cara debugging di Laravel?** `dd()`, `dump()`, `Log::info()`, membaca `storage/logs/laravel.log`, `APP_DEBUG=true`, Laravel Debugbar/Telescope, dan DevTools browser (tab Network & Console).

### Multimedia
Gambar: foto KTP, bukti transfer, gambar pengumuman, ilustrasi SVG di beranda. Video: embed YouTube di pengumuman + `<video>` HTML5 di beranda. File disimpan di `storage/app/public` dan diakses lewat `php artisan storage:link`.

### Pertanyaan unit lain yang mungkin muncul
- **Cutover aplikasi:** strategi pindah dari sistem lama, misalnya *parallel run* (dua sistem jalan bersamaan) atau *big bang*, plus migrasi data dan backup.
- **Pemantauan resource:** Task Manager / `htop`, ukuran `storage/logs`, slow query log MySQL, Laravel Telescope.
- **UAT:** buat skenario uji per use case (input, langkah, hasil yang diharapkan, hasil aktual, lulus/gagal) dan minta pengguna menandatanganinya.
- **Skalabilitas:** cache (Redis), queue, load balancer, index database, pagination (sudah dipakai).
- **Pemrograman paralel/real-time:** queue worker Laravel, simulasi angsuran yang dihitung real-time di JS, event `offline`.
- **Dampak perubahan:** misalnya kalau bunga berubah dari flat ke anuitas, yang terdampak adalah `Loan::calculate`, view simulasi, dan data lama (tetap pakai bunga lama, makanya `interest_rate` disimpan per pinjaman).

---

## 5. Latihan Tambahan (supaya benar-benar paham)

Coba kerjakan sendiri tanpa referensi:
1. Tambah fitur **edit profil** anggota (nama, HP, alamat).
2. Admin bisa **menonaktifkan** akun anggota.
3. **Export** daftar pinjaman ke PDF/Excel (library `barryvdh/laravel-dompdf` atau `maatwebsite/excel`).
4. Grafik pinjaman per bulan di dashboard admin dengan **Chart.js**.
5. Kirim **notifikasi email** saat pinjaman disetujui (Laravel Mail + Mailtrap).
6. Tulis **feature test**: anggota tidak bisa membuka pinjaman orang lain (harus 403).
