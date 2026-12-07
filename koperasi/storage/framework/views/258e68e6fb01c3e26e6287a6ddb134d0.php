<?php $__env->startSection('title', 'Konfirmasi Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="page-header">
            <div>
                <a href="<?php echo e(route('member.loans.show', $loan)); ?>" class="back-link"><i class="bi bi-arrow-left"></i> <?php echo e($loan->loan_code); ?></a>
                <h1>Konfirmasi pembayaran</h1>
                <p>Angsuran ke-<?php echo e($installmentNo); ?> dari <?php echo e($loan->tenor); ?></p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-5">
                <div class="card bg-brand-50 border-0 h-100">
                    <div class="card-body p-4">
                        <div class="small-caps mb-1">Jumlah yang harus ditransfer</div>
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="fs-2 fw-bold text-brand tabular" id="pay-amount"><?php echo 'Rp ' . number_format((float) ($loan->monthly_installment), 0, ',', '.'); ?></span>
                            <button type="button" class="btn btn-sm btn-soft" data-copy="<?php echo e($loan->monthly_installment); ?>" data-bs-toggle="tooltip" title="Salin nominal">
                                <i class="bi bi-copy"></i>
                            </button>
                        </div>

                        
                        <div class="small-caps mb-2">Transfer ke</div>
                        <div class="bg-white rounded-3 p-3 mb-3">
                            <div class="small text-muted">Bank BRI · a.n. Koperasi Sejahtera</div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-5 fw-bold tabular">0123 4567 8901 234</span>
                                <button type="button" class="btn btn-sm btn-soft" data-copy="012345678901234" data-bs-toggle="tooltip" title="Salin nomor rekening">
                                    <i class="bi bi-copy"></i>
                                </button>
                            </div>
                        </div>
                        <ol class="small text-muted ps-3 mb-0">
                            <li>Transfer sesuai nominal di atas.</li>
                            <li>Simpan bukti transfer (screenshot/foto struk).</li>
                            <li>Unggah bukti di formulir ini.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <form method="POST" action="<?php echo e(route('member.payments.store', $loan)); ?>" enctype="multipart/form-data" novalidate>
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label" for="payment_date">Tanggal transfer</label>
                                <input type="date" id="payment_date" name="payment_date" value="<?php echo e(old('payment_date', now()->toDateString())); ?>"
                                       max="<?php echo e(now()->toDateString()); ?>"
                                       class="form-control <?php $__errorArgs = ['payment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <?php $__errorArgs = ['payment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <label class="form-label">Bukti transfer</label>
                            <label class="upload-box mb-1 <?php $__errorArgs = ['proof_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <input type="file" name="proof_image" accept="image/png,image/jpeg" data-max-mb="2" required>
                                <div data-placeholder>
                                    <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                    <div class="fw-semibold mt-1">Klik atau seret bukti transfer ke sini</div>
                                    <div class="small text-muted">JPG atau PNG, maksimal 2 MB</div>
                                </div>
                                <img data-preview class="d-none" alt="Pratinjau bukti transfer">
                                <div class="small text-muted mt-2" data-filename></div>
                            </label>
                            <?php $__errorArgs = ['proof_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <button type="submit" class="btn btn-brand btn-lg w-100 mt-4">Kirim Konfirmasi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(btn.dataset.copy);
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Disalin ke clipboard', showConfirmButton: false, timer: 1800 });
        } catch (e) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Gagal menyalin', showConfirmButton: false, timer: 1800 });
        }
    }));
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\koperasi\koperasi\resources\views/member/payments/create.blade.php ENDPATH**/ ?>