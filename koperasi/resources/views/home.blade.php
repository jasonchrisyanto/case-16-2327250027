@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- Hero dengan ilustrasi (unsur multimedia: gambar) --}}
<section class="hero-home">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="hero-badge mb-3"><i class="bi bi-shield-check"></i> Koperasi simpan pinjam anggota</span>
            <h1 class="mb-3">Pinjaman koperasi yang <span class="text-brand">mudah, cepat,</span> dan transparan.</h1>
            <p class="lead text-muted mb-4">Daftar sebagai anggota, ajukan pinjaman secara online, pantau statusnya, dan konfirmasi pembayaran angsuran dari mana saja.</p>
            <div class="d-flex flex-wrap gap-2">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-brand btn-lg"><i class="bi bi-person-plus me-1"></i> Daftar Anggota</a>
                    <a href="{{ route('login') }}" class="btn btn-soft btn-lg">Saya sudah punya akun</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-brand btn-lg">Buka Dashboard <i class="bi bi-arrow-right ms-1"></i></a>
                @endguest
            </div>
            <div class="d-flex gap-4 mt-4 text-muted small">
                <span><i class="bi bi-check-circle-fill text-brand me-1"></i> Bunga flat 1%/bln</span>
                <span><i class="bi bi-check-circle-fill text-brand me-1"></i> Tenor hingga 24 bulan</span>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <img src="{{ asset('images/hero.svg') }}" alt="Ilustrasi gedung koperasi dan koin" class="img-fluid" style="max-height:360px">
        </div>
    </div>
</section>

<div class="row g-4 mb-5">
    {{-- Simulasi angsuran real-time --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h5 class="mb-1"><i class="bi bi-calculator text-brand me-1"></i> Simulasi Angsuran</h5>
                <p class="small text-muted mb-4">Geser untuk melihat perkiraan angsuran bulanan.</p>

                <div class="d-flex justify-content-between align-items-baseline mb-1">
                    <label class="form-label mb-0" for="sim-amount">Jumlah pinjaman</label>
                    <strong id="sim-amount-label" class="tabular fs-5"></strong>
                </div>
                <input type="range" class="form-range" id="sim-amount" min="500000" max="50000000" step="500000" value="5000000">
                <div class="d-flex justify-content-between small text-muted mb-3"><span>Rp 500 rb</span><span>Rp 50 jt</span></div>

                <label class="form-label">Tenor</label>
                <div class="option-grid mb-4">
                    @foreach ([3, 6, 12, 18, 24] as $t)
                        <label class="option-card">
                            <input type="radio" name="sim-tenor" value="{{ $t }}" @checked($t === 12)>
                            <span>{{ $t }}<small>bulan</small></span>
                        </label>
                    @endforeach
                </div>

                <div class="sim-result d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="small-caps">Angsuran / bulan</div>
                        <div class="big tabular" id="sim-monthly"></div>
                    </div>
                    <div class="text-end small">
                        <div class="text-muted">Total bayar</div>
                        <div class="fw-semibold tabular" id="sim-total"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Video profil (unsur multimedia: video) --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h5 class="mb-1"><i class="bi bi-play-circle text-brand me-1"></i> Kenali Koperasi Kami</h5>
                <p class="small text-muted mb-3">Video profil singkat tentang layanan koperasi.</p>
                <video class="w-100 rounded-3 bg-dark" controls preload="metadata" poster="{{ asset('images/hero.svg') }}" style="max-height:300px">
                    <source src="{{ asset('videos/profil-koperasi.mp4') }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            </div>
        </div>
    </div>
</div>

<h4 class="text-center mb-1">Cara kerjanya</h4>
<p class="text-center text-muted mb-4">Tiga langkah dari pendaftaran sampai pinjaman cair.</p>
<div class="row g-4">
    @foreach ([
        ['person-check', '1. Daftar & verifikasi', 'Isi data diri dan unggah foto KTP. Admin memverifikasi akun Anda.'],
        ['cash-coin', '2. Ajukan pinjaman', 'Pilih nominal dan tenor. Angsuran dihitung otomatis dan transparan.'],
        ['receipt', '3. Bayar & pantau', 'Unggah bukti transfer tiap bulan dan pantau sisa pinjaman Anda.'],
    ] as [$icon, $title, $desc])
        <div class="col-md-4">
            <div class="card card-hover h-100"><div class="card-body p-4">
                <div class="feature-icon"><i class="bi bi-{{ $icon }}"></i></div>
                <h6 class="fw-bold">{{ $title }}</h6>
                <p class="small text-muted mb-0">{{ $desc }}</p>
            </div></div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const amountEl = document.getElementById('sim-amount');
        const simulate = () => {
            const amount = +amountEl.value;
            const tenor = +document.querySelector('[name=sim-tenor]:checked').value;
            const total = amount + Math.round(amount * 0.01 * tenor);
            document.getElementById('sim-amount-label').textContent = rupiah(amount);
            document.getElementById('sim-monthly').textContent = rupiah(Math.ceil(total / tenor));
            document.getElementById('sim-total').textContent = rupiah(total);
        };
        amountEl.addEventListener('input', simulate);
        document.querySelectorAll('[name=sim-tenor]').forEach(r => r.addEventListener('change', simulate));
        simulate();
    })();
</script>
@endpush
