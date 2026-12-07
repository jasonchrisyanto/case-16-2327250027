@extends('layouts.app')
@section('title', 'Pinjaman '.$loan->loan_code)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('member.loans.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Pinjaman saya</a>
        <h1 class="d-flex align-items-center gap-2 flex-wrap">{{ $loan->loan_code }} @include('partials.status-badge', ['status' => $loan->status])</h1>
        <p>{{ $loan->purpose }}</p>
    </div>
    @if ($loan->status === 'approved' && ! $loan->hasPendingPayment() && $loan->nextInstallmentNo())
        <a href="{{ route('member.payments.create', $loan) }}" class="btn btn-brand btn-lg">
            <i class="bi bi-upload me-1"></i> Bayar angsuran ke-{{ $loan->nextInstallmentNo() }}
        </a>
    @endif
</div>

<div class="card mb-4"><div class="card-body py-4">@include('partials.loan-stepper', ['loan' => $loan])</div></div>

@if ($loan->status === 'rejected' && $loan->admin_note)
    <div class="alert alert-danger border-0 d-flex gap-2 mb-4">
        <i class="bi bi-x-octagon-fill"></i>
        <div><strong>Pengajuan ditolak.</strong> {{ $loan->admin_note }}
            <div class="mt-2"><a href="{{ route('member.loans.create') }}" class="btn btn-sm btn-danger">Ajukan ulang</a></div>
        </div>
    </div>
@elseif ($loan->status === 'pending')
    <div class="alert alert-warning border-0 d-flex gap-2 mb-4">
        <i class="bi bi-hourglass-split"></i>
        <div>Pengajuan Anda sedang ditinjau admin. Jadwal angsuran berlaku setelah pinjaman disetujui.</div>
    </div>
@elseif ($loan->hasPendingPayment())
    <div class="alert alert-info border-0 d-flex gap-2 mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>Pembayaran terakhir Anda sedang diverifikasi admin. Anda bisa membayar angsuran berikutnya setelah itu.</div>
    </div>
@elseif ($loan->status === 'paid_off')
    <div class="alert alert-success border-0 d-flex gap-2 mb-4">
        <i class="bi bi-patch-check-fill"></i>
        <div><strong>Selamat, pinjaman ini sudah lunas!</strong> Terima kasih telah membayar tepat waktu.</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Rincian pinjaman</div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Keperluan</dt>
                    <dd class="fw-normal">{{ $loan->purpose }}</dd>

                    <dt>Jaminan</dt>
                    <dd class="fw-normal">{{ $loan->jaminan ?: '-' }}</dd>
                    <dt>Pokok</dt><dd class="tabular">@rupiah($loan->amount)</dd>
                    <dt>Tenor</dt><dd>{{ $loan->tenor }} bulan</dd>
                    <dt>Bunga</dt><dd>{{ rtrim(rtrim($loan->interest_rate, '0'), '.') }}% / bulan (flat)</dd>
                    <dt>Total bunga</dt><dd class="tabular">@rupiah($loan->total_payable - $loan->amount)</dd>
                    <dt>Total bayar</dt><dd class="tabular">@rupiah($loan->total_payable)</dd>
                    <dt>Angsuran</dt><dd class="tabular text-brand fs-5">@rupiah($loan->monthly_installment)</dd>
                </dl>
            </div>
        </div>

        @if (in_array($loan->status, ['approved', 'paid_off']))
            @php $paid = $loan->paidInstallments(); @endphp
            <div class="card">
                <div class="card-body">
                    <div class="small-caps mb-1">Sisa pinjaman</div>
                    <div class="fs-3 fw-bold tabular mb-3">@rupiah($loan->remainingAmount())</div>
                    <div class="progress mb-2"><div class="progress-bar" style="width: {{ round($paid / $loan->tenor * 100) }}%"></div></div>
                    <div class="small text-muted">{{ $paid }} dari {{ $loan->tenor }} angsuran terbayar</div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Jadwal angsuran</div>
            @include('partials.loan-schedule', ['loan' => $loan])
        </div>
    </div>
</div>
@endsection
