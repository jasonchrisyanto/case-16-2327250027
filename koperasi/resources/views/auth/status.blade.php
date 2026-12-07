@extends('layouts.app')
@section('title', 'Cek Status Pendaftaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="text-center mb-4">
            <div class="feature-icon mx-auto"><i class="bi bi-search"></i></div>
            <h3 class="mb-1">Cek status pendaftaran</h3>
            <p class="text-muted">Masukkan email dan NIK yang Anda gunakan saat mendaftar.</p>
        </div>

        @if ($user)
            @php
                $steps = ['Pendaftaran dikirim', 'Diverifikasi admin', 'Akun aktif'];
                $rejected = $user->status === 'rejected';
            @endphp
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="avatar avatar-lg">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <div>
                            <div class="fw-bold">{{ $user->name }}</div>
                            <div class="small text-muted">Terdaftar {{ $user->created_at->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="ms-auto">@include('partials.status-badge', ['status' => $user->status])</div>
                    </div>

                    <ol class="stepper mb-4">
                        <li class="done">{{ $steps[0] }}</li>
                        <li class="{{ $user->status === 'pending' ? 'current' : ($rejected ? 'failed' : 'done') }}">{{ $rejected ? 'Ditolak' : $steps[1] }}</li>
                        <li class="{{ $user->status === 'approved' ? 'done' : '' }}">{{ $steps[2] }}</li>
                    </ol>

                    @if ($user->status === 'pending')
                        <div class="alert alert-warning border-0 small mb-0"><i class="bi bi-hourglass-split me-1"></i> Data Anda sedang ditinjau admin. Silakan cek kembali nanti.</div>
                    @elseif ($user->status === 'approved')
                        <a href="{{ route('login') }}" class="btn btn-brand w-100">Masuk ke akun saya</a>
                    @else
                        <div class="alert alert-danger border-0 small mb-2"><strong>Alasan:</strong> {{ $user->rejection_note ?? '-' }}</div>
                        <p class="small text-muted mb-0">Silakan hubungi pengurus koperasi atau daftar ulang dengan email lain.</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register.status') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="nik">NIK</label>
                        <input id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric"
                               oninput="this.value=this.value.replace(/\D/g,'')"
                               class="form-control @error('nik') is-invalid @enderror" required>
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Cek Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
