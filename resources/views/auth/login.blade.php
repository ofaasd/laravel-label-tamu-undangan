@extends('layouts.app')

@section('title', 'Login — BKMI')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card p-4">
            <h4 class="mb-3">Masuk ke Sistem</h4>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.perform') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" value="{{ old('username') }}" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" required>
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary">Masuk</button>
                </div>
            </form>

            <div class="mt-3 text-muted small">Default: <strong>mahisa</strong> / <strong>mahisa*123#</strong></div>
        </div>
    </div>
</div>
@endsection
