<?php $__env->startSection('title', $announcement->title); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="<?php echo e(route('announcements.index')); ?>" class="back-link"><i class="bi bi-arrow-left"></i> Semua pengumuman</a>

        <article class="card mt-2">
            <?php if($announcement->image): ?>
                <img src="<?php echo e(asset('storage/'.$announcement->image)); ?>" class="card-img-top" style="max-height:420px;object-fit:cover" alt="<?php echo e($announcement->title); ?>">
            <?php endif; ?>
            <div class="card-body p-4 p-lg-5">
                <h1 class="h2 mb-3"><?php echo e($announcement->title); ?></h1>
                <div class="d-flex align-items-center gap-2 text-muted small mb-4 pb-4 border-bottom">
                    <span class="avatar avatar-sm"><?php echo e(strtoupper(mb_substr($announcement->author->name, 0, 1))); ?></span>
                    <span><?php echo e($announcement->author->name); ?></span>
                    <span>·</span>
                    <span><?php echo e($announcement->created_at->translatedFormat('l, d F Y')); ?></span>
                </div>

                
                <div class="article-body mb-4"><?php echo nl2br(e($announcement->content)); ?></div>

                <?php if($embed = $announcement->embedUrl()): ?>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="<?php echo e($embed); ?>" title="Video: <?php echo e($announcement->title); ?>" allowfullscreen loading="lazy"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    </div>
                <?php endif; ?>

                <?php if(auth()->user()->isAdmin()): ?>
                    <div class="mt-4 pt-4 border-top">
                        <a href="<?php echo e(route('admin.announcements.edit', $announcement)); ?>" class="btn btn-soft btn-sm"><i class="bi bi-pencil me-1"></i> Ubah pengumuman ini</a>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\koperasi\koperasi\resources\views/announcements/show.blade.php ENDPATH**/ ?>