@extends('layouts.app')
@section('title', 'Buat Pengumuman')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.announcements.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kelola pengumuman</a>
        <h1>Buat pengumuman</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @include('admin.announcements._form', ['submitLabel' => 'Simpan Pengumuman'])
</form>
@endsection
