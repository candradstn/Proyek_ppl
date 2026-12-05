<div class="mb-3">
    <label class="form-label">NIK KTP (16 Digit)</label>
    <input type="text" name="nik_ktp" maxlength="16"
           class="form-control @error('nik_ktp') is-invalid @enderror"
           value="{{ old('nik_ktp', $tamu->nik_ktp ?? '') }}" required>
    @error('nik_ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama_lengkap"
           class="form-control @error('nama_lengkap') is-invalid @enderror"
           value="{{ old('nama_lengkap', $tamu->nama_lengkap ?? '') }}" required>
    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor HP</label>
        <input type="text" name="no_hp"
               class="form-control @error('no_hp') is-invalid @enderror"
               value="{{ old('no_hp', $tamu->no_hp ?? '') }}" required>
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Email (Opsional)</label>
        <input type="email" name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $tamu->email ?? '') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" rows="3"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $tamu->alamat ?? '') }}</textarea>
    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
