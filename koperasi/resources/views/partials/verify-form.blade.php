{{--
    Tombol verifikasi (terima/tolak) yang dipakai ulang admin untuk akun, pinjaman, dan pembayaran.
    Klik tombol membuka dialog SweetAlert (lihat public/js/app.js bagian 4).
    Variabel: $action (URL), $subject (teks, mis. "pendaftaran Budi"), $size (opsional: 'sm'), $block (opsional)
--}}
@php
    $btnSize = ($size ?? null) === 'sm' ? 'btn-sm' : '';
    $block = $block ?? false;
@endphp
<form method="POST" action="{{ $action }}" data-subject="{{ $subject }}"
      @isset($approveText) data-approve-text="{{ $approveText }}" @endisset
      class="d-flex gap-2 {{ $block ? 'w-100' : '' }}">
    @csrf @method('PATCH')
    <input type="hidden" name="decision">
    <input type="hidden" name="note">
    <button type="button" data-verify="rejected" class="btn btn-outline-danger {{ $btnSize }} {{ $block ? 'flex-fill' : '' }}">
        <i class="bi bi-x-lg"></i> Tolak
    </button>
    <button type="button" data-verify="approved" class="btn btn-success {{ $btnSize }} {{ $block ? 'flex-fill' : '' }}">
        <i class="bi bi-check-lg"></i> Terima
    </button>
</form>
