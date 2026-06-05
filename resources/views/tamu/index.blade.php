@extends('layouts.app')

@section('title', 'Daftar Tamu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-card-list me-2"></i>Daftar Tamu</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('tamu.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Tamu
        </a>
        <a href="{{ route('tamu.pdf', request()->only('search')) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

{{-- Search --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('tamu.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Cari nama, no. induk, kelas, atau alamat…"
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary btn-sm px-3">
                <i class="bi bi-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('tamu.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Nama</th>
                        <th>No. Induk</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th style="width:140px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tamus as $tamu)
                    <tr>
                        <td class="text-muted small">{{ $tamu->id }}</td>
                        <td class="fw-semibold">{{ $tamu->nama }}</td>
                        <td>
                            @if($tamu->no_induk)
                                <span class="badge badge-no-induk rounded-pill">{{ $tamu->no_induk }}</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>{{ $tamu->kelas ?? '—' }}</td>
                        <td class="text-muted small">{{ $tamu->alamat ?? '—' }}</td>
                        <td class="text-center">
                            <a href="{{ route('tamu.show', $tamu) }}"
                               class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('tamu.edit', $tamu) }}"
                               class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('tamu.destroy', $tamu) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus tamu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data tamu.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tamus->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Menampilkan {{ $tamus->firstItem() }}–{{ $tamus->lastItem() }}
                dari {{ $tamus->total() }} data
            </small>
            {{ $tamus->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection
