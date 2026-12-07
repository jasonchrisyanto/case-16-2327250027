<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
?>

<div class="card hero-card mb-4">
    <div class="card-body p-4 p-lg-5 position-relative" style="z-index:1">
        <div class="text-white-75 mb-1"><?php echo e($greeting); ?>,</div>
        <h2 class="mb-2"><?php echo e($user->name); ?></h2>
        <div class="text-white-75 small">Anggota sejak <?php echo e($user->created_at->translatedFormat('F Y')); ?></div>
    </div>
</div>

<?php if(! $user->isApproved()): ?>
    
    <?php $rejected = $user->status === 'rejected'; ?>
    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-1">Status pendaftaran akun</h5>
            <p class="text-muted small mb-4">Fitur pengajuan pinjaman akan terbuka setelah akun Anda disetujui admin.</p>
            <ol class="stepper mb-4">
                <li class="done">Pendaftaran dikirim<span class="step-date"><?php echo e($user->created_at->translatedFormat('d M Y')); ?></span></li>
                <li class="<?php echo e($rejected ? 'failed' : 'current'); ?>"><?php echo e($rejected ? 'Ditolak admin' : 'Verifikasi admin'); ?></li>
                <li>Akun aktif</li>
            </ol>
            <?php if($rejected): ?>
                <div class="alert alert-danger border-0 mb-0"><strong>Alasan penolakan:</strong> <?php echo e($user->rejection_note); ?></div>
            <?php else: ?>
                <div class="alert alert-warning border-0 mb-0"><i class="bi bi-hourglass-split me-1"></i> Data Anda sedang ditinjau. Silakan cek kembali nanti.</div>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cash-stack text-brand me-1"></i> Pinjaman aktif</span>
                    <?php if($activeLoan): ?>
                        <a href="<?php echo e(route('member.loans.show', $activeLoan)); ?>" class="small fw-semibold">Lihat detail <i class="bi bi-arrow-right"></i></a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if(! $activeLoan): ?>
                        <?php echo $__env->make('partials.empty-state', [
                            'icon' => 'wallet2', 'title' => 'Belum ada pinjaman aktif',
                            'text' => 'Butuh dana untuk usaha atau keperluan lain? Ajukan pinjaman dalam beberapa menit.',
                            'actionUrl' => route('member.loans.create'), 'actionLabel' => 'Ajukan Pinjaman',
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php elseif($activeLoan->status === 'pending'): ?>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="small-caps"><?php echo e($activeLoan->loan_code); ?></div>
                                <div class="fs-3 fw-bold tabular"><?php echo 'Rp ' . number_format((float) ($activeLoan->amount), 0, ',', '.'); ?></div>
                            </div>
                            <?php echo $__env->make('partials.status-badge', ['status' => 'pending', 'label' => 'Menunggu verifikasi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                        <p class="text-muted small mb-0">Pengajuan Anda sedang ditinjau admin. Anda akan melihat jadwal angsuran setelah pinjaman disetujui.</p>
                    <?php else: ?>
                        <?php
                            $paid = $activeLoan->paidInstallments();
                            $pct = round($paid / $activeLoan->tenor * 100);
                        ?>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <div class="small-caps">Sisa pinjaman</div>
                                <div class="fs-3 fw-bold text-brand tabular"><?php echo 'Rp ' . number_format((float) ($activeLoan->remainingAmount()), 0, ',', '.'); ?></div>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <div class="small-caps">Angsuran / bulan</div>
                                <div class="fs-5 fw-bold tabular"><?php echo 'Rp ' . number_format((float) ($activeLoan->monthly_installment), 0, ',', '.'); ?></div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Progres pelunasan</span>
                            <span class="fw-semibold"><?php echo e($paid); ?> dari <?php echo e($activeLoan->tenor); ?> angsuran</span>
                        </div>
                        <div class="progress mb-4"><div class="progress-bar" style="width: <?php echo e($pct); ?>%"></div></div>

                        <?php if($activeLoan->hasPendingPayment()): ?>
                            <div class="alert alert-warning border-0 small mb-0"><i class="bi bi-hourglass-split me-1"></i> Pembayaran terakhir Anda sedang diverifikasi admin.</div>
                        <?php else: ?>
                            <a href="<?php echo e(route('member.payments.create', $activeLoan)); ?>" class="btn btn-brand">
                                <i class="bi bi-upload me-1"></i> Bayar angsuran ke-<?php echo e($activeLoan->nextInstallmentNo()); ?>

                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-megaphone text-brand me-1"></i> Pengumuman terbaru</span>
                    <a href="<?php echo e(route('announcements.index')); ?>" class="small fw-semibold">Semua</a>
                </div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('announcements.show', $a)); ?>" class="list-group-item list-group-item-action py-3 px-4 d-flex gap-3 align-items-center">
                            <?php if($a->image): ?>
                                <img src="<?php echo e(asset('storage/'.$a->image)); ?>" alt="" class="rounded" style="width:52px;height:52px;object-fit:cover">
                            <?php else: ?>
                                <span class="stat-icon tone-teal"><i class="bi bi-megaphone"></i></span>
                            <?php endif; ?>
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?php echo e($a->title); ?></div>
                                <small class="text-muted"><?php echo e($a->created_at->diffForHumans()); ?></small>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item"><?php echo $__env->make('partials.empty-state', ['icon' => 'megaphone', 'title' => 'Belum ada pengumuman'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\koperasi\koperasi\resources\views/dashboard/member.blade.php ENDPATH**/ ?>