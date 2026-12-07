{{-- Form bersama untuk tambah & ubah pengumuman. Variabel: $announcement, $submitLabel --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label" for="title">Judul</label>
                    <input id="title" name="title" value="{{ old('title', $announcement->title) }}" maxlength="150"
                           class="form-control form-control-lg @error('title') is-invalid @enderror" placeholder="Contoh: Rapat Anggota Tahunan 2026" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="content">Isi pengumuman</label>
                        <small class="text-muted" id="content-count"></small>
                    </div>
                    <textarea id="content" name="content" rows="9" class="form-control @error('content') is-invalid @enderror"
                              placeholder="Tulis isi pengumuman. Tekan Enter untuk paragraf baru." required>{{ old('content', $announcement->content) }}</textarea>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="form-label" for="video_url">Video YouTube <span class="text-muted fw-normal">(opsional)</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text bg-white"><i class="bi bi-youtube text-danger"></i></span>
                        <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $announcement->video_url) }}"
                               placeholder="https://www.youtube.com/watch?v=..." class="form-control @error('video_url') is-invalid @enderror">
                        @error('video_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden mt-3 d-none" id="video-preview">
                        <iframe src="" title="Pratinjau video" allowfullscreen></iframe>
                    </div>
                    <div class="form-text d-none text-danger" id="video-invalid">Link belum dikenali sebagai video YouTube.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Publikasi</div>
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_published" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_published" value="1" id="is_published"
                           @checked(old('is_published', $announcement->exists ? $announcement->is_published : true))>
                    <label class="form-check-label" for="is_published">Tayangkan ke anggota</label>
                </div>
                <p class="small text-muted">Matikan untuk menyimpan sebagai draft. Draft tidak terlihat oleh anggota.</p>
                <button type="submit" class="btn btn-brand w-100">{{ $submitLabel }}</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-link w-100 text-muted">Batal</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Gambar sampul <span class="text-muted fw-normal small">(opsional)</span></div>
            <div class="card-body">
                <label class="upload-box @error('image') is-invalid @enderror">
                    <input type="file" name="image" accept="image/png,image/jpeg,image/webp" data-max-mb="2">
                    <div data-placeholder class="{{ $announcement->image ? 'd-none' : '' }}">
                        <i class="bi bi-image upload-icon"></i>
                        <div class="fw-semibold mt-1 small">Klik atau seret gambar</div>
                        <div class="small text-muted">JPG, PNG, WEBP · maks 2 MB</div>
                    </div>
                    <img data-preview class="{{ $announcement->image ? '' : 'd-none' }}" alt="Pratinjau gambar"
                         src="{{ $announcement->image ? asset('storage/'.$announcement->image) : '' }}">
                    <div class="small text-muted mt-2" data-filename></div>
                </label>
                @error('image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                @if ($announcement->image)
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                        <label class="form-check-label small" for="remove_image">Hapus gambar saat ini</label>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        // Penghitung karakter isi
        const content = document.getElementById('content'), count = document.getElementById('content-count');
        const updateCount = () => count.textContent = content.value.length.toLocaleString('id-ID') + ' karakter';
        content.addEventListener('input', updateCount); updateCount();

        // Pratinjau YouTube langsung (regex sama dengan Announcement::embedUrl)
        const input = document.getElementById('video_url');
        const box = document.getElementById('video-preview'), invalid = document.getElementById('video-invalid');
        const re = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/;
        const preview = () => {
            const m = input.value.match(re);
            box.classList.toggle('d-none', !m);
            invalid.classList.toggle('d-none', !input.value || !!m);
            const src = m ? 'https://www.youtube.com/embed/' + m[1] : '';
            if (box.querySelector('iframe').getAttribute('src') !== src) box.querySelector('iframe').src = src;
        };
        input.addEventListener('input', preview); preview();
    })();
</script>
@endpush
