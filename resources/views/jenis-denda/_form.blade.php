<div class="mb-3">
    <label for="nama_item" class="form-label">Nama Item Pelanggaran / Kerusakan <span class="text-danger">*</span></label>
    <input type="text"
           id="nama_item"
           name="nama_item"
           value="{{ old('nama_item', $item->nama_item ?? '') }}"
           class="form-control @error('nama_item') is-invalid @enderror"
           placeholder="Contoh: Merokok di Dalam Kamar / Gelas Pecah">
    @error('nama_item')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
    <select id="kategori"
            name="kategori"
            class="form-select @error('kategori') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        <option value="Pelanggaran" {{ old('kategori', $item->kategori ?? '') === 'Pelanggaran' ? 'selected' : '' }}>
            Pelanggaran
        </option>
        <option value="Kerusakan" {{ old('kategori', $item->kategori ?? '') === 'Kerusakan' ? 'selected' : '' }}>
            Kerusakan
        </option>
    </select>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nominal_denda" class="form-label">Nominal Denda (Rp) <span class="text-danger">*</span></label>
    <input type="number"
           id="nominal_denda"
           name="nominal_denda"
           value="{{ old('nominal_denda', $item->nominal_denda ?? '') }}"
           class="form-control @error('nominal_denda') is-invalid @enderror"
           min="1000"
           step="500"
           placeholder="Contoh: 150000">
    @error('nominal_denda')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
