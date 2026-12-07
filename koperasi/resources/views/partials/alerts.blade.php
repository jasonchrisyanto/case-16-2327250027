{{--
    Pesan flash tampil sebagai toast SweetAlert (public/js/app.js).
    Alert Bootstrap di <noscript> jadi cadangan jika JavaScript mati.
    Error validasi selalu tampil sebagai alert di atas halaman.
--}}
<noscript>
    @foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $class)
        @if (session($key))
            <div class="alert alert-{{ $class }}">{{ session($key) }}</div>
        @endif
    @endforeach
</noscript>

@if ($errors->any())
    <div class="alert alert-danger border-0 d-flex gap-3 align-items-start mb-4" role="alert" style="border-radius:12px">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div class="flex-grow-1">
            <div class="fw-bold mb-1">Periksa kembali isian Anda</div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
