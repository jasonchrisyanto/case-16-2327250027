/* =========================================================
   Koperasi Sejahtera — interaksi UI
   Bergantung pada: Bootstrap 5 bundle, SweetAlert2
   ========================================================= */
(function () {
    'use strict';

    const BRAND = '#0f766e';
    const rupiah = n => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
    window.rupiah = rupiah;

    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 4000, timerProgressBar: true,
        didOpen: t => { t.addEventListener('mouseenter', Swal.stopTimer); t.addEventListener('mouseleave', Swal.resumeTimer); },
    });

    /* ---------- 1. Notifikasi flash dari server ---------- */
    (window.__flash || []).forEach(f => Toast.fire({ icon: f.type, title: f.message }));

    /* ---------- 2. Tombol loading (cegah klik ganda) ---------- */
    function setLoading(form) {
        form.querySelectorAll('button[type=submit], button:not([type])').forEach(btn => {
            btn.disabled = true;
            if (!btn.dataset.original) btn.dataset.original = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border me-1" role="status"></span> Memproses...';
        });
    }
    // Didaftarkan di document (bubbling) supaya berjalan SETELAH handler konfirmasi di form.
    document.addEventListener('submit', e => {
        if (!e.defaultPrevented && !e.target.hasAttribute('data-no-loading')) setLoading(e.target);
    });
    // Kembalikan tombol jika halaman diambil dari cache (tombol Back browser)
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('button[data-original]').forEach(b => { b.disabled = false; b.innerHTML = b.dataset.original; });
    });

    /* ---------- 3. Konfirmasi aksi (hapus, dll) ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            if (form.dataset.confirmed) return;
            e.preventDefault();
            const danger = form.dataset.confirmTone === 'danger';
            Swal.fire({
                title: form.dataset.confirmTitle || 'Yakin?',
                text: form.dataset.confirm,
                icon: danger ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: form.dataset.confirmButton || 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: danger ? '#dc2626' : BRAND,
                reverseButtons: true,
            }).then(r => {
                if (!r.isConfirmed) return;
                form.dataset.confirmed = '1';
                setLoading(form);
                form.submit();
            });
        });
    });

    /* ---------- 4. Verifikasi admin: terima / tolak dengan alasan ---------- */
    document.querySelectorAll('[data-verify]').forEach(btn => {
        btn.addEventListener('click', async () => {
            const form = btn.closest('form');
            const subject = form.dataset.subject || 'data ini';
            const approve = btn.dataset.verify === 'approved';

            const result = approve
                ? await Swal.fire({
                    title: 'Terima ' + subject + '?',
                    text: form.dataset.approveText || 'Pastikan data sudah diperiksa dengan benar.',
                    icon: 'question', showCancelButton: true, reverseButtons: true,
                    confirmButtonText: 'Ya, terima', cancelButtonText: 'Batal', confirmButtonColor: '#16a34a',
                })
                : await Swal.fire({
                    title: 'Tolak ' + subject + '?',
                    input: 'textarea',
                    inputLabel: 'Alasan penolakan (akan dilihat anggota)',
                    inputPlaceholder: 'Contoh: Foto KTP tidak terbaca, mohon unggah ulang.',
                    inputAttributes: { maxlength: 500 },
                    icon: 'warning', showCancelButton: true, reverseButtons: true,
                    confirmButtonText: 'Tolak', cancelButtonText: 'Batal', confirmButtonColor: '#dc2626',
                    inputValidator: v => (!v || v.trim().length < 5) ? 'Tuliskan alasan minimal 5 karakter.' : undefined,
                });

            if (!result.isConfirmed) return;
            form.querySelector('[name=decision]').value = btn.dataset.verify;
            form.querySelector('[name=note]').value = approve ? '' : result.value.trim();
            setLoading(form);
            form.submit();
        });
    });

    /* ---------- 5. Upload gambar: preview, drag & drop, cek ukuran ---------- */
    document.querySelectorAll('.upload-box input[type=file]').forEach(input => {
        const box = input.closest('.upload-box');
        const preview = box.querySelector('[data-preview]');
        const placeholder = box.querySelector('[data-placeholder]');
        const maxMb = Number(input.dataset.maxMb || 2);

        const show = file => {
            if (!file) return;
            if (file.size > maxMb * 1024 * 1024) {
                Swal.fire({ icon: 'warning', title: 'File terlalu besar', text: `Ukuran maksimal ${maxMb} MB. File Anda ${(file.size / 1048576).toFixed(1)} MB.`, confirmButtonColor: BRAND });
                input.value = '';
                return;
            }
            if (!file.type.startsWith('image/')) {
                Swal.fire({ icon: 'warning', title: 'Format tidak didukung', text: 'Hanya file gambar (JPG/PNG) yang diperbolehkan.', confirmButtonColor: BRAND });
                input.value = '';
                return;
            }
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            placeholder && placeholder.classList.add('d-none');
            box.querySelector('[data-filename]') && (box.querySelector('[data-filename]').textContent = file.name);
        };

        input.addEventListener('change', () => show(input.files[0]));
        ['dragenter', 'dragover'].forEach(ev => box.addEventListener(ev, () => box.classList.add('dragover')));
        ['dragleave', 'drop'].forEach(ev => box.addEventListener(ev, () => box.classList.remove('dragover')));
    });

    /* ---------- 6. Tampilkan / sembunyikan password ---------- */
    document.querySelectorAll('.password-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = `<i class="bi bi-eye${show ? '-slash' : ''}"></i>`;
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    /* ---------- 7. Input Rupiah berformat (1.000.000) ---------- */
    document.querySelectorAll('[data-rupiah]').forEach(display => {
        const hidden = document.querySelector(display.dataset.rupiah);
        const sync = () => {
            const digits = display.value.replace(/\D/g, '').replace(/^0+/, '');
            display.value = digits ? Number(digits).toLocaleString('id-ID') : '';
            hidden.value = digits;
            hidden.dispatchEvent(new Event('input', { bubbles: true }));
        };
        display.addEventListener('input', sync);
        if (hidden.value) { display.value = hidden.value; sync(); }

        document.querySelectorAll(`[data-amount-for="${display.id}"]`).forEach(chip => {
            chip.addEventListener('click', () => { display.value = chip.dataset.amount; sync(); display.focus(); });
        });
    });

    /* ---------- 8. Lightbox gambar ---------- */
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        const modal = new bootstrap.Modal(lightbox);
        document.addEventListener('click', e => {
            const trigger = e.target.closest('[data-lightbox]');
            if (!trigger) return;
            e.preventDefault();
            lightbox.querySelector('img').src = trigger.dataset.lightbox;
            lightbox.querySelector('.modal-title').textContent = trigger.dataset.caption || 'Pratinjau';
            lightbox.querySelector('[data-open-original]').href = trigger.dataset.lightbox;
            modal.show();
        });
    }

    /* ---------- 9. Baris tabel yang bisa diklik ---------- */
    document.querySelectorAll('tr[data-href]').forEach(row => {
        row.classList.add('row-link');
        row.addEventListener('click', e => {
            if (e.target.closest('a, button, form, input')) return;
            window.location = row.dataset.href;
        });
    });

    /* ---------- 10. Scroll ke field error pertama ---------- */
    const firstInvalid = document.querySelector('.is-invalid');
    if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (typeof firstInvalid.focus === 'function') firstInvalid.focus({ preventScroll: true });
    }

    /* ---------- 11. Alert saat koneksi bermasalah ---------- */
    window.addEventListener('offline', () => Swal.fire({
        icon: 'error', title: 'Koneksi terputus', text: 'Periksa koneksi internet Anda. Data yang belum terkirim tidak akan tersimpan.', confirmButtonColor: BRAND,
    }));
    window.addEventListener('online', () => Toast.fire({ icon: 'success', title: 'Koneksi kembali normal' }));

    /* ---------- 12. Tooltip Bootstrap ---------- */
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
})();
