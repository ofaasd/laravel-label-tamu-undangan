@extends('layouts.app')

@section('title', 'Detail Tamu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('tamu.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="fw-bold mb-0">Detail Tamu</h4>
        </div>

        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">ID</dt>
                    <dd class="col-sm-8">{{ $tamu->id }}</dd>

                    <dt class="col-sm-4 text-muted">Nama</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $tamu->nama }}</dd>

                    <dt class="col-sm-4 text-muted">No. Induk</dt>
                    <dd class="col-sm-8">{{ $tamu->no_induk ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Kelas</dt>
                    <dd class="col-sm-8">{{ $tamu->kelas ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Alamat</dt>
                    <dd class="col-sm-8">{{ $tamu->alamat ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Dibuat</dt>
                    <dd class="col-sm-8 small text-muted">{{ $tamu->created_at->format('d M Y, H:i') }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('tamu.edit', $tamu) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form method="POST" action="{{ route('tamu.destroy', $tamu) }}"
                      onsubmit="return confirm('Yakin hapus tamu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
