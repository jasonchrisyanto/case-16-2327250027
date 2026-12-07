<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · Koperasi Sejahtera</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v=2" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center p-3">
<div class="card text-center" style="max-width:480px;width:100%">
    <div class="card-body p-5">
        <div class="stat-icon tone-@yield('tone', 'rose') mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;border-radius:50%">
            <i class="bi bi-@yield('icon', 'exclamation-triangle')"></i>
        </div>
        <div class="small-caps mb-1">Kode @yield('code')</div>
        <h1 class="h3 mb-2">@yield('heading')</h1>
        <p class="text-muted mb-4">@yield('message')</p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="javascript:history.back()" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <a href="{{ url('/') }}" class="btn btn-brand">Ke beranda</a>
        </div>
    </div>
</div>
</body>
</html>
