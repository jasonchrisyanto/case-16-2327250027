{{-- Progres status pinjaman. Variabel: $loan --}}
@php
    $s = $loan->status;
    $cls = [
        1 => 'done',
        2 => match ($s) { 'pending' => 'current', 'rejected' => 'failed', default => 'done' },
        3 => match ($s) { 'approved' => 'current', 'paid_off' => 'done', default => '' },
        4 => $s === 'paid_off' ? 'done' : '',
    ];
@endphp
<ol class="stepper">
    <li class="{{ $cls[1] }}">Diajukan<span class="step-date">{{ $loan->created_at->translatedFormat('d M Y') }}</span></li>
    <li class="{{ $cls[2] }}">
        {{ $s === 'rejected' ? 'Ditolak' : 'Diverifikasi' }}
        @if ($loan->verified_at)<span class="step-date">{{ $loan->verified_at->translatedFormat('d M Y') }}</span>@endif
    </li>
    <li class="{{ $cls[3] }}">Angsuran berjalan</li>
    <li class="{{ $cls[4] }}">Lunas</li>
</ol>
