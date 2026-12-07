@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Pembayaran</h1>
        <p>Cocokkan nominal dan tanggal di bukti transfer sebelum menerima.</p>
    </div>
</div>

@include('partials.status-tabs', [
    'current' => $status, 'route' => 'admin.payments.index', 'counts' => ['pending' => $counts['pending'] ?? 0],
    'options' => ['pending' => 'Menunggu verifikasi', 'approved' => 'Diterima', 'rejected' => 'Ditolak', 'all' => 'Semua'],
])

@if ($payments->isEmpty())
    <div class="card">
        @include('partials.empty-state', $status === 'pending'
            ? ['icon' => 'check2-all', 'title' => 'Tidak ada pembayaran yang menunggu', 'text' => 'Semua konfirmasi pembayaran sudah diverifikasi.']
            : ['icon' => 'receipt', 'title' => 'Tidak ada data'])
    </div>
@else
    <div class="row g-3">
        @foreach ($payments as $p)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="p-2">
                        <button type="button" class="thumb-btn" data-lightbox="{{ asset('storage/'.$p->proof_image) }}"
                                data-caption="Bukti {{ $p->loan->loan_code }} · angsuran ke-{{ $p->installment_no }}">
                            <img src="{{ asset('storage/'.$p->proof_image) }}" class="thumb" alt="Bukti transfer {{ $p->user->name }}" loading="lazy">
                        </button>
                    </div>
                    <div class="card-body pt-2 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm">{{ strtoupper(mb_substr($p->user->name, 0, 1)) }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $p->user->name }}</div>
                                    <a href="{{ route('admin.loans.show', $p->loan) }}" class="small">{{ $p->loan->loan_code }}</a>
                                </div>
                            </div>
                            @include('partials.status-badge', ['status' => $p->status])
                        </div>

                        <dl class="kv small my-2">
                            <dt>Angsuran</dt><dd>ke-{{ $p->installment_no }} dari {{ $p->loan->tenor }}</dd>
                            <dt>Nominal</dt><dd class="tabular">@rupiah($p->amount)</dd>
                            <dt>Tgl transfer</dt><dd>{{ $p->payment_date->translatedFormat('d M Y') }}</dd>
                            <dt>Dikirim</dt><dd class="fw-normal">{{ $p->created_at->diffForHumans() }}</dd>
                        </dl>

                        @if ($p->admin_note)
                            <div class="small text-muted mb-2"><i class="bi bi-chat-left-text me-1"></i> {{ $p->admin_note }}</div>
                        @endif

                        @if ($p->status === 'pending')
                            <div class="mt-auto pt-2">
                                @include('partials.verify-form', [
                                    'action' => route('admin.payments.verify', $p),
                                    'subject' => 'pembayaran angsuran ke-'.$p->installment_no,
                                    'approveText' => 'Pembayaran '.$p->user->name.' sebesar Rp '.number_format($p->amount, 0, ',', '.').' akan diterima.',
                                    'size' => 'sm', 'block' => true,
                                ])
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-3">{{ $payments->links() }}</div>
@endif
@endsection
