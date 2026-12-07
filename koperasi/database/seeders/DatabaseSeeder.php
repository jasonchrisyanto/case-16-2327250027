<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal untuk demo:
     *  - 1 admin
     *  - 3 anggota (approved, pending, rejected)
     *  - 1 pinjaman aktif + 1 pinjaman pending
     *  - 2 pengumuman
     * Semua password: password123
     */
    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Admin Koperasi',
            'email'    => 'admin@koperasi.test',
            'role'     => 'admin',
            'status'   => 'approved',
            'password' => 'password123',
        ]);

        $budi = User::create([
            'name'        => 'Budi Santoso',
            'email'       => 'budi@koperasi.test',
            'nik'         => '1671010101900001',
            'phone'       => '081234567801',
            'address'     => 'Jl. Rajawali No. 10, Palembang',
            'role'        => 'anggota',
            'status'      => 'approved',
            'verified_at' => now(),
            'password'    => 'password123',
        ]);

        User::create([
            'name'     => 'Siti Aminah',
            'email'    => 'siti@koperasi.test',
            'nik'      => '1671010101900002',
            'phone'    => '081234567802',
            'address'  => 'Jl. Sudirman No. 25, Palembang',
            'role'     => 'anggota',
            'status'   => 'pending',
            'password' => 'password123',
        ]);

        User::create([
            'name'           => 'Andi Wijaya',
            'email'          => 'andi@koperasi.test',
            'nik'            => '1671010101900003',
            'phone'          => '081234567803',
            'address'        => 'Jl. Demang Lebar Daun, Palembang',
            'role'           => 'anggota',
            'status'         => 'rejected',
            'rejection_note' => 'Foto KTP tidak terbaca, silakan daftar ulang.',
            'verified_at'    => now(),
            'password'       => 'password123',
        ]);

        // Pinjaman aktif milik Budi
        $budi->loans()->create(array_merge(
            Loan::calculate(5_000_000, 6),
            [
                'loan_code'   => 'PJM-'.now()->format('Ymd').'-0001',
                'amount'      => 5_000_000,
                'tenor'       => 6,
                'purpose'     => 'Modal usaha warung',
                'status'      => 'approved',
                'verified_at' => now(),
            ]
        ));

        $admin->announcements()->create([
            'title'        => 'Rapat Anggota Tahunan 2026',
            'content'      => "Diberitahukan kepada seluruh anggota koperasi bahwa Rapat Anggota Tahunan (RAT) "
                ."akan dilaksanakan pada akhir bulan ini di aula koperasi.\n\nKehadiran seluruh anggota sangat diharapkan.",
            'is_published' => true,
        ]);

        $admin->announcements()->create([
            'title'        => 'Bunga Pinjaman Flat 1% per Bulan',
            'content'      => 'Mulai periode ini, bunga pinjaman koperasi ditetapkan flat 1% per bulan '
                .'untuk semua tenor (3 sampai 24 bulan).',
            'is_published' => true,
        ]);
    }
}
