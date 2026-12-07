@extends('layouts.app')
@section('title', 'Pinjaman '.$loan->loan_code)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.loans.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Pinjaman</a>
        <h1 class="d-flex align-items-center gap-2 flex-wrap">{{ $loan->loan_code }}
            @include('partials.status-badge', ['status' => $loan->status, 'label' => $loan->status === 'approved' ? 'Berjalan' : null])
        </h1>
        <p>Diajukan {{ $loan->created_at->translatedFormat('d F Y, H:i') }}</p>
    </div>
</div>

@if ($loan->status === 'pending')
    <div class="card border-warning mb-4" style="border-width:1.5px">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-bold"><i class="bi bi-exclamation-circle text-warning me-1"></i> Pengajuan menunggu verifikasi</div>
                <div class="small text-muted">Anggota akan langsung bisa membayar angsuran setelah pinjaman disetujui.</div>
            </div>
            @include('partials.verify-form', [
                'action' => route('admin.loans.verify', $loan),
                'subject' => 'pinjaman '.$loan->loan_code,
                'approveText' => 'Pinjaman sebesar Rp '.number_format($loan->amount, 0, ',', '.').' untuk '.$loan->user->name.' akan disetujui.',
            ])
        </div>
    </div>
@endif

<div class="card mb-4"><div class="card-body py-4">@include('partials.loan-stepper', ['loan' => $loan])</div></div>

@if ($loan->admin_note)
    <div class="alert {{ $loan->status === 'rejected' ? 'alert-danger' : 'alert-secondary' }} border-0 mb-4"><strong>Catatan admin:</strong> {{ $loan->admin_note }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Peminjam</div>
            <div class="card-body">
                <a href="{{ route('admin.members.show', $loan->user) }}" class="d-flex align-items-center gap-3 text-decoration-none text-reset mb-3">
                    <span class="avatar avatar-lg">{{ strtoupper(mb_substr($loan->user->name, 0, 1)) }}</span>
                    <div>
                        <div class="fw-bold">{{ $loan->user->name }}</div>
                        <div class="small text-muted">{{ $loan->user->email }}</div>
                    </div>
                </a>
                <dl class="kv">
                    <dt>NIK</dt><dd class="tabular">{{ $loan->user->nik ?? '-' }}</dd>
                    <dt>No. HP</dt><dd>{{ $loan->user->phone ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Rincian pinjaman</div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Keperluan</dt><dd class="fw-normal">{{ $loan->purpose }}</dd>
                    <dt>Jaminan</dt><dd class="fw-normal">{{ $loan->jaminan ?: '-' }}</dd>
                    <dt>Pokok</dt><dd class="tabular">@rupiah($loan->amount)</dd>
                    <dt>Tenor</dt><dd>{{ $loan->tenor }} bulan</dd>
                    <dt>Bunga</dt><dd>{{ rtrim(rtrim($loan->interest_rate, '0'), '.') }}% / bulan</dd>
                    <dt>Total bayar</dt><dd class="tabular">@rupiah($loan->total_payable)</dd>
                    <dt>Angsuran</dt><dd class="tabular text-brand">@rupiah($loan->monthly_installment)</dd>
                    @if (in_array($loan->status, ['approved', 'paid_off']))
                        <dt>Terbayar</dt><dd>{{ $loan->paidInstallments() }} / {{ $loan->tenor }}</dd>
                        <dt>Sisa</dt><dd class="tabular text-danger">@rupiah($loan->remainingAmount())</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Jadwal angsuran</div>
            @if (in_array($loan->status, ['approved', 'paid_off']))
                @include('partials.loan-schedule', ['loan' => $loan])
            @else
                @include('partials.empty-state', [
                    'icon' => 'calendar3',
                    'title' => $loan->status === 'rejected' ? 'Pinjaman ditolak' : 'Belum ada jadwal',
                    'text' => $loan->status === 'rejected' ? 'Tidak ada jadwal angsuran untuk pinjaman yang ditolak.' : 'Jadwal angsuran dibuat setelah pinjaman disetujui.',
                ])
            @endif
        </div>
    </div>
</div>
@endsection
