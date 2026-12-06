<div class="mb-3">
    <label class="form-label">Nama Tipe Kamar</label>
    <input type="text" name="nama_tipe"
           class="form-control @error('nama_tipe') is-invalid @enderror"
           value="{{ old('nama_tipe', $tipe->nama_tipe ?? '') }}" required>
    @error('nama_tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kapasitas Tamu (Orang)</label>
        <input type="number" name="kapasitas_tamu" min="1" max="10"
               class="form-control @error('kapasitas_tamu') is-invalid @enderror"
               value="{{ old('kapasitas_tamu', $tipe->kapasitas_tamu ?? 2) }}" required>
        @error('kapasitas_tamu') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Harga per Malam (Rp)</label>
        <input type="number" name="harga_per_malam" min="50000" step="10000"
               class="form-control @error('harga_per_malam') is-invalid @enderror"
               value="{{ old('harga_per_malam', $tipe->harga_per_malam ?? '') }}" required>
        @error('harga_per_malam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Fasilitas</label>
    <textarea name="fasilitas" rows="3"
              class="form-control @error('fasilitas') is-invalid @enderror">{{ old('fasilitas', $tipe->fasilitas ?? '') }}</textarea>
    @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
