@extends('layouts.app')
@section('title', 'Kelola Pengumuman')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola pengumuman</h1>
        <p>Buat, ubah, dan hapus pengumuman untuk anggota.</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Buat Pengumuman</a>
</div>

<div class="card">
    @if ($announcements->isEmpty())
        @include('partials.empty-state', [
            'icon' => 'megaphone', 'title' => 'Belum ada pengumuman',
            'text' => 'Bagikan informasi penting seperti jadwal rapat atau perubahan bunga kepada anggota.',
            'actionUrl' => route('admin.announcements.create'), 'actionLabel' => 'Buat Pengumuman',
        ])
    @else
        <div class="table-responsive">
            <table class="table table-modern">
                <thead><tr><th>Pengumuman</th><th>Media</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @foreach ($announcements as $a)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($a->image)
                                    <img src="{{ asset('storage/'.$a->image) }}" class="rounded" style="width:64px;height:46px;object-fit:cover" alt="">
                                @else
                                    <span class="stat-icon tone-teal" style="width:64px;height:46px"><i class="bi bi-megaphone"></i></span>
                                @endif
                                <div style="min-width:0">
                                    <div class="fw-semibold">{{ $a->title }}</div>
                                    <div class="small text-muted text-truncate" style="max-width:340px">{{ \Illuminate\Support\Str::limit($a->content, 80) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <i class="bi bi-image {{ $a->image ? 'text-brand' : 'text-black-50 opacity-25' }}" data-bs-toggle="tooltip" title="{{ $a->image ? 'Ada gambar' : 'Tanpa gambar' }}"></i>
                            <i class="bi bi-youtube ms-1 {{ $a->video_url ? 'text-danger' : 'text-black-50 opacity-25' }}" data-bs-toggle="tooltip" title="{{ $a->video_url ? 'Ada video' : 'Tanpa video' }}"></i>
                        </td>
                        <td>
                            @include('partials.status-badge', $a->is_published ? ['status' => 'approved', 'label' => 'Tayang'] : ['status' => 'draft', 'label' => 'Draft'])
                        </td>
                        <td class="small">{{ $a->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end text-nowrap">
                            @if ($a->is_published)
                                <a href="{{ route('announcements.show', $a) }}" class="btn btn-sm btn-soft" data-bs-toggle="tooltip" title="Lihat"><i class="bi bi-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.announcements.edit', $a) }}" class="btn btn-sm btn-soft" data-bs-toggle="tooltip" title="Ubah"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $a) }}" class="d-inline"
                                  data-confirm="Pengumuman &quot;{{ $a->title }}&quot; akan dihapus permanen beserta gambarnya."
                                  data-confirm-title="Hapus pengumuman?" data-confirm-button="Ya, hapus" data-confirm-tone="danger">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft text-danger" data-bs-toggle="tooltip" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $announcements->links() }}</div>
@endsection
