@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="row g-0">
            <div class="col-lg-5 d-none d-lg-block">@include('partials.auth-side')</div>
            <div class="col-lg-7">
                <div class="auth-form">
                    <h3 class="mb-1">Selamat datang kembali</h3>
                    <p class="text-muted mb-4">Masuk sebagai anggota atau admin koperasi.</p>

                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <div class="password-field">
                                <input type="password" id="password" name="password" autocomplete="current-password"
                                       class="form-control @error('password') is-invalid @enderror" required>
                                <button type="button" class="password-toggle" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 btn-lg">Masuk</button>
                    </form>

                    <div class="text-center small mt-4">
                        Belum jadi anggota? <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a>
                        <span class="text-muted mx-1">·</span>
                        <a href="{{ route('register.status') }}">Cek status pendaftaran</a>
                    </div>

                    @if (app()->environment('local'))
                        <div class="demo-accounts mt-4">
                            <div class="fw-semibold mb-1"><i class="bi bi-info-circle"></i> Akun demo (password: password123)</div>
                            <button type="button" data-demo="admin@koperasi.test">Admin</button> ·
                            <button type="button" data-demo="budi@koperasi.test">Budi (aktif)</button> ·
                            <button type="button" data-demo="siti@koperasi.test">Siti (menunggu)</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Isi otomatis akun demo (hanya tampil saat APP_ENV=local)
    document.querySelectorAll('[data-demo]').forEach(b => b.addEventListener('click', () => {
        document.getElementById('email').value = b.dataset.demo;
        document.getElementById('password').value = 'password123';
    }));
</script>
@endpush
