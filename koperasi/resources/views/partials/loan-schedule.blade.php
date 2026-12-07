{{--
    Jadwal angsuran per bulan beserta status pembayarannya.
    Variabel: $loan (dengan relasi payments terurut terbaru lebih dulu)
    Jatuh tempo = tanggal pinjaman disetujui + n bulan.
--}}
@php
    $base = $loan->verified_at ?? $loan->created_at;
    $byNo = $loan->payments->groupBy('installment_no');   // urutan terbaru lebih dulu
    $next = $loan->status === 'approved' ? $loan->nextInstallmentNo() : null;
@endphp
<div class="table-responsive">
    <table class="table table-modern">
        <thead>
            <tr><th>Ke-</th><th>Jatuh tempo</th><th class="text-end">Jumlah</th><th>Status</th><th class="text-end">Bukti</th></tr>
        </thead>
        <tbody>
        @for ($i = 1; $i <= $loan->tenor; $i++)
            @php
                $due = $base->copy()->addMonthsNoOverflow($i);
                $payment = optional($byNo->get($i))->first();
                $isNext = $i === $next && (! $payment || $payment->status === 'rejected');
            @endphp
            <tr class="{{ $isNext ? 'table-warning' : '' }}">
                <td class="fw-semibold">{{ $i }}</td>
                <td>
                    {{ $due->translatedFormat('d M Y') }}
                    @if ($isNext && $due->isPast())
                        <div class="small text-danger fw-semibold">Terlambat {{ max(1, (int) abs($due->diffInDays(now()))) }} hari</div>
                    @endif
                </td>
                <td class="text-end tabular">@rupiah($loan->monthly_installment)</td>
                <td>
                    @if ($payment && $payment->status === 'approved')
                        @include('partials.status-badge', ['status' => 'approved', 'label' => 'Lunas'])
                        <div class="small text-muted">dibayar {{ $payment->payment_date->translatedFormat('d M Y') }}</div>
                    @elseif ($payment && $payment->status === 'pending')
                        @include('partials.status-badge', ['status' => 'pending', 'label' => 'Menunggu verifikasi'])
                    @elseif ($payment && $payment->status === 'rejected')
                        @include('partials.status-badge', ['status' => 'rejected', 'label' => 'Ditolak, bayar ulang'])
                        @if ($payment->admin_note)<div class="small text-muted">{{ $payment->admin_note }}</div>@endif
                    @elseif ($isNext)
                        @include('partials.status-badge', ['status' => 'due', 'label' => 'Bayar berikutnya'])
                    @else
                        @include('partials.status-badge', ['status' => 'draft', 'label' => 'Belum dibayar'])
                    @endif
                </td>
                <td class="text-end">
                    @if ($payment)
                        <button type="button" class="btn btn-soft btn-sm" data-lightbox="{{ asset('storage/'.$payment->proof_image) }}"
                                data-caption="Bukti angsuran ke-{{ $i }}"><i class="bi bi-image"></i></button>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
        @endfor
        </tbody>
    </table>
</div>
