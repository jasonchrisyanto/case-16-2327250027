@extends('layouts.app')
@section('title', 'Anggota')

@section('content')
<div class="page-header">
    <div>
        <h1>Anggota</h1>
        <p>Verifikasi pendaftaran dan lihat data anggota koperasi.</p>
    </div>
    <form method="GET" class="d-flex gap-2" role="search">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, email, atau NIK" style="min-width:220px">
        </div>
    </form>
</div>

@include('partials.status-tabs', [
    'current' => $status, 'route' => 'admin.members.index', 'counts' => ['pending' => $counts['pending'] ?? 0],
    'options' => ['pending' => 'Menunggu verifikasi', 'approved' => 'Aktif', 'rejected' => 'Ditolak', 'all' => 'Semua'],
])

<div class="card">
    @if ($members->isEmpty())
        @include('partials.empty-state', $status === 'pending' && ! request('q')
            ? ['icon' => 'check2-all', 'title' => 'Semua pendaftaran sudah diverifikasi', 'text' => 'Tidak ada pendaftaran baru yang menunggu.']
            : ['icon' => 'search', 'title' => 'Tidak ada data', 'text' => 'Coba ubah filter atau kata kunci pencarian.'])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead><tr><th>Anggota</th><th>NIK</th><th>No. HP</th><th>Terdaftar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @foreach ($members as $m)
                    <tr data-href="{{ route('admin.members.show', $m) }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar">{{ strtoupper(mb_substr($m->name, 0, 1)) }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $m->name }}</div>
                                    <div class="small text-muted">{{ $m->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="tabular small">{{ $m->nik }}</td>
                        <td class="small">{{ $m->phone }}</td>
                        <td class="small">{{ $m->created_at->diffForHumans() }}</td>
                        <td>@include('partials.status-badge', ['status' => $m->status, 'label' => $m->status === 'approved' ? 'Aktif' : null])</td>
                        <td class="text-end">
                            <a href="{{ route('admin.members.show', $m) }}" class="btn btn-sm {{ $m->status === 'pending' ? 'btn-brand' : 'btn-soft' }}">
                                {{ $m->status === 'pending' ? 'Tinjau' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $members->links() }}</div>
@endsection
