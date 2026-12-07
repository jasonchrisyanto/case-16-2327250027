@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Riwayat pembayaran</h1>
        <p>Semua konfirmasi pembayaran angsuran yang pernah Anda kirim.</p>
    </div>
</div>

<div class="card">
    @if ($payments->isEmpty())
        @include('partials.empty-state', ['icon' => 'receipt', 'title' => 'Belum ada pembayaran', 'text' => 'Konfirmasi pembayaran angsuran Anda akan tercatat di sini.'])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr><th>Pinjaman</th><th>Angsuran</th><th>Tanggal transfer</th><th class="text-end">Jumlah</th><th>Status</th><th class="text-end">Bukti</th></tr>
                </thead>
                <tbody>
                @foreach ($payments as $p)
                    <tr>
                        <td><a href="{{ route('member.loans.show', $p->loan) }}" class="fw-semibold">{{ $p->loan->loan_code }}</a></td>
                        <td>Ke-{{ $p->installment_no }}</td>
                        <td>{{ $p->payment_date->translatedFormat('d M Y') }}</td>
                        <td class="text-end tabular">@rupiah($p->amount)</td>
                        <td>
                            @include('partials.status-badge', ['status' => $p->status])
                            @if ($p->admin_note)<div class="small text-muted mt-1">{{ $p->admin_note }}</div>@endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-soft btn-sm" data-lightbox="{{ asset('storage/'.$p->proof_image) }}"
                                    data-caption="Bukti {{ $p->loan->loan_code }} · angsuran ke-{{ $p->installment_no }}"><i class="bi bi-image"></i></button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
