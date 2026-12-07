<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Beranda'); ?> · Koperasi Sejahtera</title>
    <link rel="icon" href="<?php echo e(asset('images/hero.svg')); ?>">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>?v=2" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<?php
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
?>

<nav class="navbar navbar-expand-lg app-nav py-2">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e($authUser ? route('dashboard') : route('home')); ?>">
            <span class="brand-mark"><i class="bi bi-bank2"></i></span> Koperasi Sejahtera
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-lg-auto gap-lg-1 mt-2 mt-lg-0">
                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $pattern, $icon, $label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs($pattern) ? 'active' : ''); ?>" href="<?php echo e(route($route)); ?>">
                            <i class="bi bi-<?php echo e($icon); ?>"></i> <?php echo e($label); ?>

                            <?php if($count): ?>
                                <span class="nav-count" title="<?php echo e($count); ?> menunggu verifikasi"><?php echo e($count); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-2 mt-2 mt-lg-0">
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-chip" href="#" data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm"><?php echo e(strtoupper(mb_substr($authUser->name, 0, 1))); ?></span>
                            <span class="d-lg-none d-xl-inline"><?php echo e(\Illuminate\Support\Str::words($authUser->name, 2, '')); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-2" style="min-width: 230px">
                            <li class="px-2 py-2">
                                <div class="fw-semibold"><?php echo e($authUser->name); ?></div>
                                <div class="small text-muted"><?php echo e($authUser->email); ?></div>
                                <span class="status status-<?php echo e($authUser->isAdmin() ? 'paid_off' : 'approved'); ?> mt-2">
                                    <?php echo e($authUser->isAdmin() ? 'Administrator' : 'Anggota'); ?>

                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" data-no-loading>
                                    <?php echo csrf_field(); ?>
                                    <button class="dropdown-item rounded text-danger"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('register.status')); ?>"><i class="bi bi-search"></i> Cek Status</a></li>
                    <li class="nav-item"><a class="btn btn-soft btn-sm" href="<?php echo e(route('login')); ?>">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-brand btn-sm" href="<?php echo e(route('register')); ?>">Daftar Anggota</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4 py-lg-5">
    <div class="container">
        <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</main>

<footer class="app-footer py-3">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; <?php echo e(date('Y')); ?> Koperasi Sejahtera</span>
        <span>Bunga flat 1% / bulan · Tenor 3–24 bulan</span>
    </div>
</footer>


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

<?php
    $flash = collect(['success', 'error', 'warning', 'info'])
        ->filter(fn ($t) => session()->has($t))
        ->map(fn ($t) => ['type' => $t, 'message' => session($t)])
        ->values();
?>
<script>window.__flash = <?php echo json_encode($flash, 15, 512) ?>;</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo e(asset('js/app.js')); ?>?v=2"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\koperasi\resources\views/layouts/app.blade.php ENDPATH**/ ?>