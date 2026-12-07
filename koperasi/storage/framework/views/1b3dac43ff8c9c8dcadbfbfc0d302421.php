<?php $__env->startSection('title', 'Pinjaman Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Pinjaman saya</h1>
        <p>Riwayat semua pengajuan pinjaman Anda.</p>
    </div>
    <a href="<?php echo e(route('member.loans.create')); ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Ajukan Pinjaman</a>
</div>

<div class="card">
    <?php if($loans->isEmpty()): ?>
        <?php echo $__env->make('partials.empty-state', [
            'icon' => 'wallet2', 'title' => 'Belum ada pengajuan pinjaman',
            'text' => 'Ajukan pinjaman pertama Anda. Angsuran dihitung otomatis sebelum Anda mengirim.',
            'actionUrl' => route('member.loans.create'), 'actionLabel' => 'Ajukan Pinjaman',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th class="text-end">Jumlah</th><th>Tenor</th><th class="text-end">Angsuran</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-href="<?php echo e(route('member.loans.show', $loan)); ?>">
                        <td>
                            <div class="fw-semibold"><?php echo e($loan->loan_code); ?></div>
                            <div class="small text-muted text-truncate" style="max-width:200px"><?php echo e($loan->purpose); ?></div>
                        </td>
                        <td><?php echo e($loan->created_at->translatedFormat('d M Y')); ?></td>
                        <td class="text-end tabular fw-semibold"><?php echo 'Rp ' . number_format((float) ($loan->amount), 0, ',', '.'); ?></td>
                        <td><?php echo e($loan->tenor); ?> bln</td>
                        <td class="text-end tabular"><?php echo 'Rp ' . number_format((float) ($loan->monthly_installment), 0, ',', '.'); ?></td>
                        <td><?php echo $__env->make('partials.status-badge', ['status' => $loan->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="text-end"><i class="bi bi-chevron-right text-muted"></i></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($loans->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\koperasi\koperasi\resources\views/member/loans/index.blade.php ENDPATH**/ ?>