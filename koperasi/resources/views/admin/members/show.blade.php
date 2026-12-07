@extends('layouts.app')
@section('title', $member->name)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.members.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Anggota</a>
        <div class="d-flex align-items-center gap-3">
            <span class="avatar avatar-lg">{{ strtoupper(mb_substr($member->name, 0, 1)) }}</span>
            <div>
                <h1 class="d-flex align-items-center gap-2 flex-wrap">{{ $member->name }}
                    @include('partials.status-badge', ['status' => $member->status, 'label' => $member->status === 'approved' ? 'Aktif' : null])
                </h1>
                <p>Terdaftar {{ $member->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>
        </div>
    </div>
</div>

@if ($member->status === 'pending')
    <div class="card border-warning mb-4" style="border-width:1.5px">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-bold"><i class="bi bi-exclamation-circle text-warning me-1"></i> Pendaftaran menunggu verifikasi</div>
                <div class="small text-muted">Cocokkan nama dan NIK dengan foto KTP sebelum menerima.</div>
            </div>
            @include('partials.verify-form', [
                'action' => route('admin.members.verify', $member),
                'subject' => 'pendaftaran '.$member->name,
                'approveText' => 'Anggota akan bisa mengajukan pinjaman setelah diterima.',
            ])
        </div>
    </div>
@elseif ($member->status === 'rejected')
    <div class="alert alert-danger border-0 mb-4"><strong>Ditolak:</strong> {{ $member->rejection_note }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Data diri</div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Nama lengkap</dt><dd>{{ $member->name }}</dd>
                    <dt>NIK</dt><dd class="tabular">{{ $member->nik }}</dd>
                    <dt>Email</dt><dd>{{ $member->email }}</dd>
                    <dt>No. HP</dt><dd>{{ $member->phone }}</dd>
                    <dt>Alamat</dt><dd class="fw-normal">{{ $member->address }}</dd>
                    @if ($member->verified_at)
                        <dt>Diverifikasi</dt><dd>{{ $member->verified_at->translatedFormat('d F Y, H:i') }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Foto KTP</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if ($member->ktp_photo)
                    <button type="button" class="thumb-btn" data-lightbox="{{ asset('storage/'.$member->ktp_photo) }}" data-caption="KTP {{ $member->name }}">
                        <img src="{{ asset('storage/'.$member->ktp_photo) }}" class="img-fluid rounded-3" style="max-height:260px" alt="KTP {{ $member->name }}">
                    </button>
                @else
                    @include('partials.empty-state', ['icon' => 'person-vcard', 'title' => 'Tidak ada foto KTP', 'text' => 'Data ini berasal dari seeder.'])
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">Riwayat pinjaman</div>
    @if ($member->loans->isEmpty())
        @include('partials.empty-state', ['icon' => 'wallet2', 'title' => 'Belum pernah mengajukan pinjaman'])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead><tr><th>Kode</th><th>Tanggal</th><th class="text-end">Jumlah</th><th>Tenor</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($member->loans as $loan)
                    <tr data-href="{{ route('admin.loans.show', $loan) }}">
                        <td class="fw-semibold">{{ $loan->loan_code }}</td>
                        <td>{{ $loan->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end tabular">@rupiah($loan->amount)</td>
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
