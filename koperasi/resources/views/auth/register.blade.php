@extends('layouts.app')
@section('title', 'Daftar Anggota')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="row g-0">
            <div class="col-lg-4 d-none d-lg-block">@include('partials.auth-side')</div>
            <div class="col-lg-8">
                <div class="auth-form">
                    <h3 class="mb-1">Daftar sebagai anggota</h3>
                    <p class="text-muted mb-4">Akun aktif setelah diverifikasi admin, biasanya dalam 1×24 jam.</p>

                    {{-- enctype multipart wajib untuk upload file --}}
                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="form-section-title">Data diri</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Nama lengkap (sesuai KTP)</label>
                                <input id="name" name="name" value="{{ old('name') }}" autocomplete="name"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="nik">NIK</label>
                                <input id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" placeholder="16 digit angka"
                                       oninput="this.value=this.value.replace(/\D/g,'')"
                                       class="form-control @error('nik') is-invalid @enderror" required>
                                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">No. HP / WhatsApp</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" autocomplete="tel"
                                       class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Alamat lengkap</label>
                                <textarea id="address" name="address" rows="2" autocomplete="street-address"
                                          class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-section-title">Foto KTP</div>
                        <label class="upload-box @error('ktp_photo') is-invalid @enderror">
                            <input type="file" name="ktp_photo" accept="image/png,image/jpeg" data-max-mb="2" required>
                            <div data-placeholder>
                                <i class="bi bi-person-vcard upload-icon"></i>
                                <div class="fw-semibold mt-1">Klik atau seret foto KTP ke sini</div>
                                <div class="small text-muted">JPG atau PNG, maksimal 2 MB. Pastikan tulisan terbaca jelas.</div>
                            </div>
                            <img data-preview class="d-none" alt="Pratinjau KTP">
                            <div class="small text-muted mt-2" data-filename></div>
                        </label>
                        @error('ktp_photo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                        <div class="form-section-title">Keamanan akun</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="password">Password</label>
                                <div class="password-field">
                                    <input type="password" id="password" name="password" autocomplete="new-password"
                                           class="form-control @error('password') is-invalid @enderror" required>
                                    <button type="button" class="password-toggle" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-text">Minimal 8 karakter.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="password_confirmation">Ulangi password</label>
                                <div class="password-field">
                                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control" required>
                                    <button type="button" class="password-toggle" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 mt-4">Kirim Pendaftaran</button>
                        <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
