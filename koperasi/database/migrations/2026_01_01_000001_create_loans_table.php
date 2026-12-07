<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel loans menyimpan pengajuan pinjaman anggota.
     * Bunga flat per bulan; angsuran dihitung saat pengajuan dibuat.
     */
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('loan_code')->unique();                 // contoh: PJM-20261202-0001
            $table->unsignedBigInteger('amount');                  // pokok pinjaman (Rupiah)
            $table->unsignedTinyInteger('tenor');                  // lama pinjaman (bulan)
            $table->decimal('interest_rate', 5, 2)->default(1.00); // % per bulan (flat)
            $table->unsignedBigInteger('total_payable');           // pokok + total bunga
            $table->unsignedBigInteger('monthly_installment');     // angsuran per bulan
            $table->string('purpose');                             // keperluan pinjaman
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid_off'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
