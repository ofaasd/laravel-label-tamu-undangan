<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Tamu BKMI')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .table thead th { background-color: #1a5276; color: #fff; border: none; }
        .btn-primary { background-color: #1a5276; border-color: #1a5276; }
        .btn-primary:hover { background-color: #154360; border-color: #154360; }
        .badge-no-induk { background-color: #eaf4fb; color: #1a5276; font-size: .78rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#1a5276;">
    <div class="container d-flex justify-content-between">
        <a class="navbar-brand" href="{{ route('tamu.index') }}">
            <i class="bi bi-people-fill me-2"></i>BKMI — Daftar Tamu
        </a>

        @if(session('user'))
            <div class="d-flex align-items-center text-white">
                <span class="me-3">{{ session('user') }}</span>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light">Keluar</a>
            </div>
        @endif
    </div>
</nav>

<div class="container my-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
