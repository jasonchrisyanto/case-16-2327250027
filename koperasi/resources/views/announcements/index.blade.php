@extends('layouts.app')
@section('title', 'Pengumuman')

@section('content')
<div class="page-header">
    <div>
        <h1>Pengumuman</h1>
        <p>Informasi dan kabar terbaru dari pengurus koperasi.</p>
    </div>
</div>

@if ($announcements->isEmpty())
    <div class="card">@include('partials.empty-state', ['icon' => 'megaphone', 'title' => 'Belum ada pengumuman', 'text' => 'Pengumuman dari pengurus akan muncul di sini.'])</div>
@else
    <div class="row g-4">
        @foreach ($announcements as $a)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('announcements.show', $a) }}" class="card card-hover h-100 text-decoration-none text-reset">
                    @if ($a->image)
                        <img src="{{ asset('storage/'.$a->image) }}" class="announce-img" alt="{{ $a->title }}">
                    @else
                        <div class="announce-placeholder"><i class="bi bi-megaphone"></i></div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex gap-2 align-items-center small text-muted mb-2">
                            <i class="bi bi-calendar3"></i> {{ $a->created_at->translatedFormat('d M Y') }}
                            @if ($a->video_url)
                                <span class="ms-auto text-danger"><i class="bi bi-play-btn-fill"></i> Video</span>
                            @endif
                        </div>
                        <h6 class="fw-bold mb-2">{{ $a->title }}</h6>
                        <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($a->content, 110) }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $announcements->links() }}</div>
@endif
@endsection
