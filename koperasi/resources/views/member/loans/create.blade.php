@extends('layouts.app')
@section('title', 'Ajukan Pinjaman')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('member.loans.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Pinjaman saya</a>
        <h1>Ajukan pinjaman</h1>
        <p>Bunga flat {{ $rate }}% per bulan. Lihat rincian angsuran sebelum mengirim.</p>
    </div>
</div>

<form method="POST" action="{{ route('member.loans.store') }}" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    {{-- Nominal: input tampilan berformat Rupiah + input tersembunyi berisi angka murni --}}
                    <label class="form-label" for="amount_display">Jumlah pinjaman</label>
                    <div class="input-group input-group-lg has-validation">
                        <span class="input-group-text">Rp</span>
                        <input type="text" id="amount_display" inputmode="numeric" autocomplete="off" data-rupiah="#amount"
                               class="form-control fw-bold tabular @error('amount') is-invalid @enderror" placeholder="0">
                        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <input type="hidden" name="amount" id="amount" value="{{ old('amount', 5000000) }}">
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach ([1000000, 2500000, 5000000, 10000000, 25000000] as $quick)
                            <button type="button" class="chip" data-amount-for="amount_display" data-amount="{{ $quick }}">
                                {{ $quick >= 1000000 ? ($quick / 1000000).' jt' : ($quick / 1000).' rb' }}
                            </button>
                        @endforeach
                    </div>
                    <div class="form-text">Minimal @rupiah($min), maksimal @rupiah($max).</div>

                    <label class="form-label mt-4">Tenor (lama pinjaman)</label>
                    <div class="option-grid">
                        @foreach ($tenors as $t)
                            <label class="option-card">
                                <input type="radio" name="tenor" value="{{ $t }}" @checked((int) old('tenor', 12) === $t)>
                                <span>{{ $t }}<small>bulan</small></span>
                            </label>
                        @endforeach
                    </div>
                    @error('tenor') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                    <label class="form-label mt-4" for="purpose">Keperluan pinjaman</label>
                    <input id="purpose" name="purpose" value="{{ old('purpose') }}" maxlength="255"
                           placeholder="Contoh: modal usaha warung, biaya pendidikan anak"
                           class="form-control @error('purpose') is-invalid @enderror" required>
                    @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    <label class="form-label mt-4" for="jaminan">
                        Jaminan / agunan <span class="text-muted fw-normal">(opsional)</span>
                    </label>
                    <input id="jaminan" name="jaminan" value="{{ old('jaminan') }}" maxlength="255"
                           placeholder="Contoh: BPKB motor, sertifikat tanah, emas 10 gram"
                           class="form-control @error('jaminan') is-invalid @enderror">
                    @error('jaminan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card position-sticky" style="top: 90px">
                <div class="card-header">Rincian angsuran</div>
                <div class="card-body">
                    <div class="sim-result mb-3">
                        <div class="small-caps">Angsuran per bulan</div>
                        <div class="big tabular" id="r-monthly">-</div>
                        <div class="small text-muted" id="r-tenor"></div>
                    </div>
                    <dl class="kv mb-3">
                        <dt>Pokok pinjaman</dt><dd class="tabular text-end" id="r-amount">-</dd>
                        <dt>Total bunga</dt><dd class="tabular text-end" id="r-interest">-</dd>
                        <dt>Total bayar</dt><dd class="tabular text-end" id="r-total">-</dd>
                    </dl>
                    <div id="r-warning" class="alert alert-warning border-0 small py-2 d-none"></div>
                    <button type="submit" class="btn btn-brand btn-lg w-100">Kirim Pengajuan</button>
                    <p class="small text-muted text-center mt-2 mb-0">Pengajuan akan diverifikasi admin terlebih dahulu.</p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Perhitungan di browser hanya untuk tampilan. Nilai resmi dihitung ulang di server (Loan::calculate).
    (() => {
        const RATE = {{ $rate }} / 100, MIN = {{ $min }}, MAX = {{ $max }};
        const amountEl = document.getElementById('amount');
        const $ = id => document.getElementById(id);

        const calc = () => {
            const amount = +amountEl.value || 0;
            const tenor = +document.querySelector('[name=tenor]:checked').value;
            const interest = Math.round(amount * RATE * tenor);
            $('r-amount').textContent = rupiah(amount);
            $('r-interest').textContent = rupiah(interest);
            $('r-total').textContent = rupiah(amount + interest);
            $('r-monthly').textContent = amount ? rupiah(Math.ceil((amount + interest) / tenor)) : '-';
            $('r-tenor').textContent = `selama ${tenor} bulan`;

            const warn = $('r-warning');
            const msg = amount && amount < MIN ? `Minimal pinjaman ${rupiah(MIN)}.` : (amount > MAX ? `Maksimal pinjaman ${rupiah(MAX)}.` : '');
            warn.textContent = msg;
            warn.classList.toggle('d-none', !msg);
        };
        amountEl.addEventListener('input', calc);
        document.querySelectorAll('[name=tenor]').forEach(r => r.addEventListener('change', calc));
        calc();
    })();
</script>
@endpush
