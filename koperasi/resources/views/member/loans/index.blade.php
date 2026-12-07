@extends('layouts.app')
@section('title', 'Pinjaman Saya')

@section('content')
<div class="page-header">
    <div>
        <h1>Pinjaman saya</h1>
        <p>Riwayat semua pengajuan pinjaman Anda.</p>
    </div>
    <a href="{{ route('member.loans.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Ajukan Pinjaman</a>
</div>

<div class="card">
    @if ($loans->isEmpty())
        @include('partials.empty-state', [
            'icon' => 'wallet2', 'title' => 'Belum ada pengajuan pinjaman',
            'text' => 'Ajukan pinjaman pertama Anda. Angsuran dihitung otomatis sebelum Anda mengirim.',
            'actionUrl' => route('member.loans.create'), 'actionLabel' => 'Ajukan Pinjaman',
        ])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th class="text-end">Jumlah</th><th>Tenor</th><th class="text-end">Angsuran</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($loans as $loan)
                    <tr data-href="{{ route('member.loans.show', $loan) }}">
                        <td>
                            <div class="fw-semibold">{{ $loan->loan_code }}</div>
                            <div class="small text-muted text-truncate" style="max-width:200px">{{ $loan->purpose }}</div>
                        </td>
                        <td>{{ $loan->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end tabular fw-semibold">@rupiah($loan->amount)</td>
                        <td>{{ $loan->tenor }} bln</td>
                        <td class="text-end tabular">@rupiah($loan->monthly_installment)</td>
                        <td>@include('partials.status-badge', ['status' => $loan->status])</td>
                        <td class="text-end"><i class="bi bi-chevron-right text-muted"></i></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $loans->links() }}</div>
@endsection
