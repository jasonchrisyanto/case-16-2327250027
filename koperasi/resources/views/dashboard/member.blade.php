@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="card hero-card mb-4">
    <div class="card-body p-4 p-lg-5 position-relative" style="z-index:1">
        <div class="text-white-75 mb-1">{{ $greeting }},</div>
        <h2 class="mb-2">{{ $user->name }}</h2>
        <div class="text-white-75 small">Anggota sejak {{ $user->created_at->translatedFormat('F Y') }}</div>
    </div>
</div>

@if (! $user->isApproved())
    {{-- Akun belum aktif: tampilkan progres verifikasi --}}
    @php $rejected = $user->status === 'rejected'; @endphp
    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-1">Status pendaftaran akun</h5>
            <p class="text-muted small mb-4">Fitur pengajuan pinjaman akan terbuka setelah akun Anda disetujui admin.</p>
            <ol class="stepper mb-4">
                <li class="done">Pendaftaran dikirim<span class="step-date">{{ $user->created_at->translatedFormat('d M Y') }}</span></li>
                <li class="{{ $rejected ? 'failed' : 'current' }}">{{ $rejected ? 'Ditolak admin' : 'Verifikasi admin' }}</li>
                <li>Akun aktif</li>
            </ol>
            @if ($rejected)
                <div class="alert alert-danger border-0 mb-0"><strong>Alasan penolakan:</strong> {{ $user->rejection_note }}</div>
            @else
                <div class="alert alert-warning border-0 mb-0"><i class="bi bi-hourglass-split me-1"></i> Data Anda sedang ditinjau. Silakan cek kembali nanti.</div>
            @endif
        </div>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cash-stack text-brand me-1"></i> Pinjaman aktif</span>
                    @if ($activeLoan)
                        <a href="{{ route('member.loans.show', $activeLoan) }}" class="small fw-semibold">Lihat detail <i class="bi bi-arrow-right"></i></a>
                    @endif
                </div>
                <div class="card-body">
                    @if (! $activeLoan)
                        @include('partials.empty-state', [
                            'icon' => 'wallet2', 'title' => 'Belum ada pinjaman aktif',
                            'text' => 'Butuh dana untuk usaha atau keperluan lain? Ajukan pinjaman dalam beberapa menit.',
                            'actionUrl' => route('member.loans.create'), 'actionLabel' => 'Ajukan Pinjaman',
                        ])
                    @elseif ($activeLoan->status === 'pending')
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="small-caps">{{ $activeLoan->loan_code }}</div>
                                <div class="fs-3 fw-bold tabular">@rupiah($activeLoan->amount)</div>
                            </div>
                            @include('partials.status-badge', ['status' => 'pending', 'label' => 'Menunggu verifikasi'])
                        </div>
                        <p class="text-muted small mb-0">Pengajuan Anda sedang ditinjau admin. Anda akan melihat jadwal angsuran setelah pinjaman disetujui.</p>
                    @else
                        @php
                            $paid = $activeLoan->paidInstallments();
                            $pct = round($paid / $activeLoan->tenor * 100);
                        @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <div class="small-caps">Sisa pinjaman</div>
                                <div class="fs-3 fw-bold text-brand tabular">@rupiah($activeLoan->remainingAmount())</div>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <div class="small-caps">Angsuran / bulan</div>
                                <div class="fs-5 fw-bold tabular">@rupiah($activeLoan->monthly_installment)</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Progres pelunasan</span>
                            <span class="fw-semibold">{{ $paid }} dari {{ $activeLoan->tenor }} angsuran</span>
                        </div>
                        <div class="progress mb-4"><div class="progress-bar" style="width: {{ $pct }}%"></div></div>

                        @if ($activeLoan->hasPendingPayment())
                            <div class="alert alert-warning border-0 small mb-0"><i class="bi bi-hourglass-split me-1"></i> Pembayaran terakhir Anda sedang diverifikasi admin.</div>
                        @else
                            <a href="{{ route('member.payments.create', $activeLoan) }}" class="btn btn-brand">
                                <i class="bi bi-upload me-1"></i> Bayar angsuran ke-{{ $activeLoan->nextInstallmentNo() }}
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-megaphone text-brand me-1"></i> Pengumuman terbaru</span>
                    <a href="{{ route('announcements.index') }}" class="small fw-semibold">Semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($announcements as $a)
                        <a href="{{ route('announcements.show', $a) }}" class="list-group-item list-group-item-action py-3 px-4 d-flex gap-3 align-items-center">
                            @if ($a->image)
                                <img src="{{ asset('storage/'.$a->image) }}" alt="" class="rounded" style="width:52px;height:52px;object-fit:cover">
                            @else
                                <span class="stat-icon tone-teal"><i class="bi bi-megaphone"></i></span>
                            @endif
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate">{{ $a->title }}</div>
                                <small class="text-muted">{{ $a->created_at->diffForHumans() }}</small>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item">@include('partials.empty-state', ['icon' => 'megaphone', 'title' => 'Belum ada pengumuman'])</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
