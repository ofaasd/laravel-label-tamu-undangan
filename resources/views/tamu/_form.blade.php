{{-- Nama --}}
<div class="mb-3">
    <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
    <input type="text" id="nama" name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $tamu->nama ?? '') }}"
           placeholder="Masukkan nama lengkap" autofocus>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- No. Induk --}}
<div class="mb-3">
    <label for="no_induk" class="form-label fw-semibold">No. Induk</label>
    <input type="text" id="no_induk" name="no_induk"
           class="form-control @error('no_induk') is-invalid @enderror"
           value="{{ old('no_induk', $tamu->no_induk ?? '') }}"
           placeholder="Opsional — boleh dikosongkan">
    @error('no_induk')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Nomor induk anggota / keanggotaan (opsional, harus unik).</div>
</div>

{{-- Kelas --}}
<div class="mb-3">
    <label for="kelas" class="form-label fw-semibold">Kelas</label>
    <input type="text" id="kelas" name="kelas"
           class="form-control @error('kelas') is-invalid @enderror"
           value="{{ old('kelas', $tamu->kelas ?? '') }}"
           placeholder="Masukkan kelas / rombongan (opsional)">
    @error('kelas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Tuliskan kelas atau rombongan jika ada.</div>
</div>

{{-- Alamat --}}
<div class="mb-3">
    <label for="alamat" class="form-label fw-semibold">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3"
              class="form-control @error('alamat') is-invalid @enderror"
              placeholder="Opsional — alamat lengkap">{{ old('alamat', $tamu->alamat ?? '') }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
