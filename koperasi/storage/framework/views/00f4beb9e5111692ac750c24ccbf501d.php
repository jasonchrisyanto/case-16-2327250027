<?php $__env->startSection('title', 'Anggota'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Anggota</h1>
        <p>Verifikasi pendaftaran dan lihat data anggota koperasi.</p>
    </div>
    <form method="GET" class="d-flex gap-2" role="search">
        <input type="hidden" name="status" value="<?php echo e($status); ?>">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Nama, email, atau NIK" style="min-width:220px">
        </div>
    </form>
</div>

<?php echo $__env->make('partials.status-tabs', [
    'current' => $status, 'route' => 'admin.members.index', 'counts' => ['pending' => $counts['pending'] ?? 0],
    'options' => ['pending' => 'Menunggu verifikasi', 'approved' => 'Aktif', 'rejected' => 'Ditolak', 'all' => 'Semua'],
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card">
    <?php if($members->isEmpty()): ?>
        <?php echo $__env->make('partials.empty-state', $status === 'pending' && ! request('q')
            ? ['icon' => 'check2-all', 'title' => 'Semua pendaftaran sudah diverifikasi', 'text' => 'Tidak ada pendaftaran baru yang menunggu.']
            : ['icon' => 'search', 'title' => 'Tidak ada data', 'text' => 'Coba ubah filter atau kata kunci pencarian.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead><tr><th>Anggota</th><th>NIK</th><th>No. HP</th><th>Terdaftar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-href="<?php echo e(route('admin.members.show', $m)); ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar"><?php echo e(strtoupper(mb_substr($m->name, 0, 1))); ?></span>
                                <div>
                                    <div class="fw-semibold"><?php echo e($m->name); ?></div>
                                    <div class="small text-muted"><?php echo e($m->email); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="tabular small"><?php echo e($m->nik); ?></td>
                        <td class="small"><?php echo e($m->phone); ?></td>
                        <td class="small"><?php echo e($m->created_at->diffForHumans()); ?></td>
                        <td><?php echo $__env->make('partials.status-badge', ['status' => $m->status, 'label' => $m->status === 'approved' ? 'Aktif' : null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="text-end">
                            <a href="<?php echo e(route('admin.members.show', $m)); ?>" class="btn btn-sm <?php echo e($m->status === 'pending' ? 'btn-brand' : 'btn-soft'); ?>">
                                <?php echo e($m->status === 'pending' ? 'Tinjau' : 'Detail'); ?>

                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($members->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\koperasi\koperasi\resources\views/admin/members/index.blade.php ENDPATH**/ ?>