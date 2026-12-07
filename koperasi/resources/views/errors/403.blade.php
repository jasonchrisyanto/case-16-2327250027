@extends('errors.layout')
@section('code', '403')
@section('icon', 'shield-lock')
@section('tone', 'rose')
@section('heading', 'Akses Ditolak')
@section('message')
    {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}
@endsection
