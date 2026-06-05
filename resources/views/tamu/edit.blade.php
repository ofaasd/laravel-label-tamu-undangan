@extends('layouts.app')

@section('title', 'Edit Tamu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('tamu.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="fw-bold mb-0">Edit Tamu</h4>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('tamu.update', $tamu) }}">
                    @csrf
                    @method('PUT')
                    @include('tamu._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Perbarui
                        </button>
                        <a href="{{ route('tamu.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
