@extends('layouts.app')
@section('title', 'Pinjaman')

@section('content')
<div class="page-header">
    <div>
        <h1>Pinjaman</h1>
        <p>Verifikasi pengajuan dan pantau pinjaman yang berjalan.</p>
    </div>
    <form method="GET" class="d-flex gap-2" role="search">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Kode pinjaman" style="min-width:200px">
        </div>
    </form>
</div>

@include('partials.status-tabs', [
    'current' => $status, 'route' => 'admin.loans.index', 'counts' => ['pending' => $counts['pending'] ?? 0],
    'options' => ['pending' => 'Menunggu verifikasi', 'approved' => 'Berjalan', 'paid_off' => 'Lunas', 'rejected' => 'Ditolak', 'all' => 'Semua'],
])

<div class="card">
    @if ($loans->isEmpty())
        @include('partials.empty-state', $status === 'pending' && ! request('q')
            ? ['icon' => 'check2-all', 'title' => 'Tidak ada pengajuan yang menunggu', 'text' => 'Semua pengajuan pinjaman sudah diverifikasi.']
            : ['icon' => 'search', 'title' => 'Tidak ada data', 'text' => 'Coba ubah filter atau kata kunci pencarian.'])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr><th>Anggota</th><th>Kode</th><th class="text-end">Jumlah</th><th>Tenor</th><th class="text-end">Angsuran</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @foreach ($loans as $loan)
                    <tr data-href="{{ route('admin.loans.show', $loan) }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm">{{ strtoupper(mb_substr($loan->user->name, 0, 1)) }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $loan->user->name }}</div>
                                    <div class="small text-muted text-truncate" style="max-width:180px">{{ $loan->purpose }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $loan->loan_code }}</td>
                        <td class="text-end tabular fw-semibold">@rupiah($loan->amount)</td>
                        <td>{{ $loan->tenor }} bln</td>
                        <td class="text-end tabular">@rupiah($loan->monthly_installment)</td>
                        <td>@include('partials.status-badge', ['status' => $loan->status, 'label' => $loan->status === 'approved' ? 'Berjalan' : null])</td>
                        <td class="text-end">
                            <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm {{ $loan->status === 'pending' ? 'btn-brand' : 'btn-soft' }}">
                                {{ $loan->status === 'pending' ? 'Tinjau' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $loans->links() }}</div>
@endsection
