<?php $__env->startSection('title', 'Masuk'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="row g-0">
            <div class="col-lg-5 d-none d-lg-block"><?php echo $__env->make('partials.auth-side', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div class="col-lg-7">
                <div class="auth-form">
                    <h3 class="mb-1">Selamat datang kembali</h3>
                    <p class="text-muted mb-4">Masuk sebagai anggota atau admin koperasi.</p>

                    <form method="POST" action="<?php echo e(route('login')); ?>" novalidate>
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email"
                                   class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="nama@email.com" required autofocus>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <div class="password-field">
                                <input type="password" id="password" name="password" autocomplete="current-password"
                                       class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <button type="button" class="password-toggle" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 btn-lg">Masuk</button>
                    </form>

                    <div class="text-center small mt-4">
                        Belum jadi anggota? <a href="<?php echo e(route('register')); ?>" class="fw-semibold">Daftar sekarang</a>
                        <span class="text-muted mx-1">·</span>
                        <a href="<?php echo e(route('register.status')); ?>">Cek status pendaftaran</a>
                    </div>

                    <?php if(app()->environment('local')): ?>
                        <div class="demo-accounts mt-4">
                            <div class="fw-semibold mb-1"><i class="bi bi-info-circle"></i> Akun demo (password: password123)</div>
                            <button type="button" data-demo="admin@koperasi.test">Admin</button> ·
                            <button type="button" data-demo="budi@koperasi.test">Budi (aktif)</button> ·
                            <button type="button" data-demo="siti@koperasi.test">Siti (menunggu)</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Isi otomatis akun demo (hanya tampil saat APP_ENV=local)
    document.querySelectorAll('[data-demo]').forEach(b => b.addEventListener('click', () => {
        document.getElementById('email').value = b.dataset.demo;
        document.getElementById('password').value = 'password123';
    }));
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\koperasi\koperasi\resources\views/auth/login.blade.php ENDPATH**/ ?>