
<div class="empty">
    <div class="empty-icon"><i class="bi bi-<?php echo e($icon ?? 'inbox'); ?>"></i></div>
    <h6><?php echo e($title); ?></h6>
    <?php if(isset($text)): ?> <p><?php echo e($text); ?></p> <?php endif; ?>
    <?php if(isset($actionUrl)): ?>
        <a href="<?php echo e($actionUrl); ?>" class="btn btn-brand btn-sm"><?php echo e($actionLabel); ?></a>
    <?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\koperasi\resources\views/partials/empty-state.blade.php ENDPATH**/ ?>