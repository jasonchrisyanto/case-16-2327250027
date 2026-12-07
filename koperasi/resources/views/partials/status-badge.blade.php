{{-- Badge status. Variabel: $status, opsional $label untuk menimpa teks --}}
@php
    $labels = [
        'pending'  => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'paid_off' => 'Lunas',
        'draft'    => 'Draft',
        'due'      => 'Jatuh tempo',
    ];
@endphp
<span class="status status-{{ $status }}">{{ $label ?? ($labels[$status] ?? ucfirst($status)) }}</span>
