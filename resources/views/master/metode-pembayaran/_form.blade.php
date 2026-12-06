<div class="mb-3">
    <label class="form-label">Nama Metode Pembayaran</label>
    <input type="text" name="nama_metode" maxlength="50"
           class="form-control"
           value="{{ old('nama_metode', $metodePembayaran->nama_metode ?? '') }}"
           required>
    @error('nama_metode') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nomor Rekening (Opsional)</label>
    <input type="text" name="nomor_rekening" maxlength="50"
           class="form-control"
           value="{{ old('nomor_rekening', $metodePembayaran->nomor_rekening ?? '') }}">
    @error('nomor_rekening') <div class="text-danger">{{ $message }}</div> @enderror
</div>
