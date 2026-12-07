@extends('layouts.app')
@section('title', 'Ubah Pengumuman')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.announcements.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kelola pengumuman</a>
        <h1>Ubah pengumuman</h1>
        <p>Terakhir diubah {{ $announcement->updated_at->diffForHumans() }}</p>
    </div>
</div>

{{-- HTML form hanya mendukung GET/POST, jadi PUT dikirim lewat @method --}}
<form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" novalidate>
    @csrf @method('PUT')
    @include('admin.announcements._form', ['submitLabel' => 'Simpan Perubahan'])
</form>
@endsection
