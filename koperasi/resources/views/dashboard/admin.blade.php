@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Buat Pengumuman</a>
</div>

{{-- Perlu tindakan --}}
<div class="small-caps mb-2">Perlu tindakan</div>
<div class="row g-3 mb-4">
    @foreach ([
        ['Pendaftaran anggota', $stats['pending_members'], 'person-exclamation', route('admin.members.index')],
        ['Pengajuan pinjaman', $stats['pending_loans'], 'hourglass-split', route('admin.loans.index')],
        ['Konfirmasi pembayaran', $stats['pending_payments'], 'receipt-cutoff', route('admin.payments.index')],
    ] as [$label, $value, $icon, $url])
        <div class="col-md-4">
            <a href="{{ $url }}" class="text-decoration-none text-reset">
                <div class="card card-hover action-card {{ $value ? '' : 'is-clear' }} h-100">
                    <div class="card-body stat">
                        <span class="stat-icon {{ $value ? 'tone-amber' : 'tone-green' }}"><i class="bi bi-{{ $value ? $icon : 'check2-all' }}"></i></span>
                        <div class="flex-grow-1">
                            <div class="stat-value tabular">{{ $value }}</div>
                            <div class="stat-label">{{ $label }} {{ $value ? 'menunggu' : '· semua beres' }}</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

{{-- Ringkasan --}}
<div class="small-caps mb-2">Ringkasan</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body stat">
            <span class="stat-icon tone-teal"><i class="bi bi-people"></i></span>
            <div><div class="stat-value tabular">{{ $stats['total_members'] }}</div><div class="stat-label">Anggota aktif</div></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body stat">
            <span class="stat-icon tone-blue"><i class="bi bi-cash-stack"></i></span>
            <div><div class="stat-value tabular">{{ $stats['active_loans'] }}</div><div class="stat-label">Pinjaman berjalan</div></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body stat">
            <span class="stat-icon tone-green"><i class="bi bi-graph-up-arrow"></i></span>
            <div><div class="stat-value tabular fs-4">@rupiah($stats['disbursed'])</div><div class="stat-label">Total dana tersalurkan</div></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Pengajuan pinjaman terbaru</span>
        <a href="{{ route('admin.loans.index', ['status' => 'all']) }}" class="small fw-semibold">Lihat semua</a>
    </div>
    @if ($latestLoans->isEmpty())
        @include('partials.empty-state', ['icon' => 'inbox', 'title' => 'Belum ada pengajuan pinjaman'])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead><tr><th>Anggota</th><th>Kode</th><th class="text-end">Jumlah</th><th>Tenor</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($latestLoans as $loan)
                    <tr data-href="{{ route('admin.loans.show', $loan) }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm">{{ strtoupper(mb_substr($loan->user->name, 0, 1)) }}</span>
                                <span class="fw-semibold">{{ $loan->user->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted small">{{ $loan->loan_code }}</td>
                        <td class="text-end tabular fw-semibold">@rupiah($loan->amount)</td>
                        <td>{{ $loan->tenor }} bln</td>
                        <td>@include('partials.status-badge', ['status' => $loan->status])</td>
                        <td class="text-end"><i class="bi bi-chevron-right text-muted"></i></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
