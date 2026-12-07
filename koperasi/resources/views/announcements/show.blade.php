@extends('layouts.app')
@section('title', $announcement->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('announcements.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Semua pengumuman</a>

        <article class="card mt-2">
            @if ($announcement->image)
                <img src="{{ asset('storage/'.$announcement->image) }}" class="card-img-top" style="max-height:420px;object-fit:cover" alt="{{ $announcement->title }}">
            @endif
            <div class="card-body p-4 p-lg-5">
                <h1 class="h2 mb-3">{{ $announcement->title }}</h1>
                <div class="d-flex align-items-center gap-2 text-muted small mb-4 pb-4 border-bottom">
                    <span class="avatar avatar-sm">{{ strtoupper(mb_substr($announcement->author->name, 0, 1)) }}</span>
                    <span>{{ $announcement->author->name }}</span>
                    <span>·</span>
                    <span>{{ $announcement->created_at->translatedFormat('l, d F Y') }}</span>
                </div>

                {{-- nl2br(e()) = escape HTML dulu (anti XSS), lalu ubah baris baru menjadi <br> --}}
                <div class="article-body mb-4">{!! nl2br(e($announcement->content)) !!}</div>

                @if ($embed = $announcement->embedUrl())
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="{{ $embed }}" title="Video: {{ $announcement->title }}" allowfullscreen loading="lazy"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    </div>
                @endif

                @if (auth()->user()->isAdmin())
                    <div class="mt-4 pt-4 border-top">
                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-soft btn-sm"><i class="bi bi-pencil me-1"></i> Ubah pengumuman ini</a>
                    </div>
                @endif
            </div>
        </article>
    </div>
</div>
@endsection
