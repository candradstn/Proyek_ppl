<div class="mb-3">
    <label for="nama_channel" class="form-label">Nama Channel Reservasi <span class="text-danger">*</span></label>
    <input type="text"
           id="nama_channel"
           name="nama_channel"
           value="{{ old('nama_channel', $channel->nama_channel ?? '') }}"
           class="form-control @error('nama_channel') is-invalid @enderror"
           placeholder="Contoh: Di Tempat / Online Website">
    @error('nama_channel')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="skema_bayar_awal" class="form-label">Skema Pembayaran Awal <span class="text-danger">*</span></label>
    <select id="skema_bayar_awal"
            name="skema_bayar_awal"
            class="form-select @error('skema_bayar_awal') is-invalid @enderror">
        <option value="">-- Pilih Skema Bayar --</option>
        <option value="Lunas" {{ old('skema_bayar_awal', $channel->skema_bayar_awal ?? '') === 'Lunas' ? 'selected' : '' }}>
            Lunas (100% di awal)
        </option>
        <option value="DP" {{ old('skema_bayar_awal', $channel->skema_bayar_awal ?? '') === 'DP' ? 'selected' : '' }}>
            DP (Uang Muka)
        </option>
    </select>
    @error('skema_bayar_awal')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="persen_bayar_awal" class="form-label">Persentase Bayar Awal (%) <span class="text-danger">*</span></label>
    <input type="number"
           id="persen_bayar_awal"
           name="persen_bayar_awal"
           value="{{ old('persen_bayar_awal', $channel->persen_bayar_awal ?? '') }}"
           class="form-control @error('persen_bayar_awal') is-invalid @enderror"
           min="1"
           max="100"
           placeholder="Isi 100 untuk Lunas atau 30 untuk DP">
    @error('persen_bayar_awal')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
