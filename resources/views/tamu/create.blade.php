@extends('layouts.app')

@section('title', 'Tambah Tamu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('tamu.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="fw-bold mb-0">Tambah Tamu Baru</h4>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Import dari Excel / CSV</h5>
                <p class="text-muted small">Ekspor daftar tamu dari Google Sheets lalu unggah file Excel/CSV di bawah ini. Gunakan header kolom: <strong>Nama</strong>, <strong>No Induk</strong>, <strong>Kelas</strong>, <strong>Alamat</strong>.</p>
                <form method="POST" action="{{ route('tamu.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="excel_file" class="form-label">Pilih file Excel / CSV</label>
                        <input type="file" accept=".csv,.xls,.xlsx" class="form-control @error('excel_file') is-invalid @enderror" id="excel_file" name="excel_file">
                        @error('excel_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">File yang diterima: .csv, .xls, .xlsx.</div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-upload me-1"></i>Import dari Excel
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('tamu.store') }}">
                    @csrf
                    @include('tamu._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="{{ route('tamu.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
