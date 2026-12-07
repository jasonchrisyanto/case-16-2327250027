<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') · Koperasi Sejahtera</title>
    <link rel="icon" href="{{ asset('images/hero.svg') }}">

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Framework CSS: Bootstrap 5 + Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v=2" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $authUser = auth()->user();
    $navItems = [];
    if ($authUser?->isAdmin()) {
        $navItems = [
            ['dashboard', 'dashboard', 'grid', 'Dashboard', null],
            ['admin.members.index', 'admin.members.*', 'people', 'Anggota', $pendingCounts['members'] ?? 0],
            ['admin.loans.index', 'admin.loans.*', 'cash-stack', 'Pinjaman', $pendingCounts['loans'] ?? 0],
            ['admin.payments.index', 'admin.payments.*', 'receipt', 'Pembayaran', $pendingCounts['payments'] ?? 0],
            ['admin.announcements.index', 'admin.announcements.*', 'megaphone', 'Pengumuman', null],
        ];
    } elseif ($authUser) {
        $navItems[] = ['dashboard', 'dashboard', 'grid', 'Dashboard', null];
        if ($authUser->isApproved()) {
            $navItems[] = ['member.loans.index', 'member.loans.*', 'cash-stack', 'Pinjaman Saya', null];
            $navItems[] = ['member.payments.index', 'member.payments.*', 'receipt', 'Pembayaran', null];
        }
        $navItems[] = ['announcements.index', 'announcements.*', 'megaphone', 'Pengumuman', null];
    }
@endphp

<nav class="navbar navbar-expand-lg app-nav py-2">
    <div class="container">
        <a class="navbar-brand" href="{{ $authUser ? route('dashboard') : route('home') }}">
            <span class="brand-mark"><i class="bi bi-bank2"></i></span> Koperasi Sejahtera
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-lg-auto gap-lg-1 mt-2 mt-lg-0">
                @foreach ($navItems as [$route, $pattern, $icon, $label, $count])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">
                            <i class="bi bi-{{ $icon }}"></i> {{ $label }}
                            @if ($count)
                                <span class="nav-count" title="{{ $count }} menunggu verifikasi">{{ $count }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-2 mt-2 mt-lg-0">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-chip" href="#" data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm">{{ strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
                            <span class="d-lg-none d-xl-inline">{{ \Illuminate\Support\Str::words($authUser->name, 2, '') }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-2" style="min-width: 230px">
                            <li class="px-2 py-2">
                                <div class="fw-semibold">{{ $authUser->name }}</div>
                                <div class="small text-muted">{{ $authUser->email }}</div>
                                <span class="status status-{{ $authUser->isAdmin() ? 'paid_off' : 'approved' }} mt-2">
                                    {{ $authUser->isAdmin() ? 'Administrator' : 'Anggota' }}
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" data-no-loading>
                                    @csrf
                                    <button class="dropdown-item rounded text-danger"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('register.status') }}"><i class="bi bi-search"></i> Cek Status</a></li>
                    <li class="nav-item"><a class="btn btn-soft btn-sm" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-brand btn-sm" href="{{ route('register') }}">Daftar Anggota</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="py-4 py-lg-5">
    <div class="container">
        @include('partials.alerts')
        @yield('content')
    </div>
</main>

<footer class="app-footer py-3">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} Koperasi Sejahtera</span>
        <span>Bunga flat 1% / bulan · Tenor 3–24 bulan</span>
    </div>
</footer>

{{-- Lightbox untuk melihat gambar (KTP, bukti transfer) --}}
<div class="modal fade" id="lightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Pratinjau</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img src="" alt="Pratinjau gambar" class="img-fluid rounded" style="max-height:70vh">
            </div>
            <div class="modal-footer">
                <a href="#" target="_blank" class="btn btn-soft btn-sm" data-open-original><i class="bi bi-box-arrow-up-right"></i> Buka ukuran asli</a>
            </div>
        </div>
    </div>
</div>

@php
    $flash = collect(['success', 'error', 'warning', 'info'])
        ->filter(fn ($t) => session()->has($t))
        ->map(fn ($t) => ['type' => $t, 'message' => session($t)])
        ->values();
@endphp
<script>window.__flash = @json($flash);</script>

{{-- Library eksternal: Bootstrap JS + SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/app.js') }}?v=2"></script>
@stack('scripts')
</body>
</html>
