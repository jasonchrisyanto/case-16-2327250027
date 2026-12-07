@extends('layouts.app')
@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="page-header">
            <div>
                <a href="{{ route('member.loans.show', $loan) }}" class="back-link"><i class="bi bi-arrow-left"></i> {{ $loan->loan_code }}</a>
                <h1>Konfirmasi pembayaran</h1>
                <p>Angsuran ke-{{ $installmentNo }} dari {{ $loan->tenor }}</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-5">
                <div class="card bg-brand-50 border-0 h-100">
                    <div class="card-body p-4">
                        <div class="small-caps mb-1">Jumlah yang harus ditransfer</div>
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="fs-2 fw-bold text-brand tabular" id="pay-amount">@rupiah($loan->monthly_installment)</span>
                            <button type="button" class="btn btn-sm btn-soft" data-copy="{{ $loan->monthly_installment }}" data-bs-toggle="tooltip" title="Salin nominal">
                                <i class="bi bi-copy"></i>
                            </button>
                        </div>

                        {{-- Nomor rekening contoh untuk latihan; ganti sesuai rekening koperasi --}}
                        <div class="small-caps mb-2">Transfer ke</div>
                        <div class="bg-white rounded-3 p-3 mb-3">
                            <div class="small text-muted">Bank BRI · a.n. Koperasi Sejahtera</div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-5 fw-bold tabular">0123 4567 8901 234</span>
                                <button type="button" class="btn btn-sm btn-soft" data-copy="012345678901234" data-bs-toggle="tooltip" title="Salin nomor rekening">
                                    <i class="bi bi-copy"></i>
                                </button>
                            </div>
                        </div>
                        <ol class="small text-muted ps-3 mb-0">
                            <li>Transfer sesuai nominal di atas.</li>
                            <li>Simpan bukti transfer (screenshot/foto struk).</li>
                            <li>Unggah bukti di formulir ini.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('member.payments.store', $loan) }}" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="payment_date">Tanggal transfer</label>
                                <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}"
                                       max="{{ now()->toDateString() }}"
                                       class="form-control @error('payment_date') is-invalid @enderror" required>
                                @error('payment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <label class="form-label">Bukti transfer</label>
                            <label class="upload-box mb-1 @error('proof_image') is-invalid @enderror">
                                <input type="file" name="proof_image" accept="image/png,image/jpeg" data-max-mb="2" required>
                                <div data-placeholder>
                                    <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                    <div class="fw-semibold mt-1">Klik atau seret bukti transfer ke sini</div>
                                    <div class="small text-muted">JPG atau PNG, maksimal 2 MB</div>
                                </div>
                                <img data-preview class="d-none" alt="Pratinjau bukti transfer">
                                <div class="small text-muted mt-2" data-filename></div>
                            </label>
                            @error('proof_image') <div class="text-danger small">{{ $message }}</div> @enderror

                            <button type="submit" class="btn btn-brand btn-lg w-100 mt-4">Kirim Konfirmasi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(btn.dataset.copy);
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Disalin ke clipboard', showConfirmButton: false, timer: 1800 });
        } catch (e) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Gagal menyalin', showConfirmButton: false, timer: 1800 });
        }
    }));
</script>
@endpush
