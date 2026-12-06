<div class="mb-3">
    <label class="form-label">Tipe Kamar</label>
    <select name="id_tipe" class="form-select" required>
        <option value="">-- Pilih tipe kamar --</option>

        @foreach ($tipeKamars as $tipe)
            <option value="{{ $tipe->id_tipe }}"
                {{ old('id_tipe', $kamar->id_tipe ?? '') == $tipe->id_tipe ? 'selected' : '' }}>
                {{ $tipe->nama_tipe }}
            </option>
        @endforeach
    </select>
    @error('id_tipe') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor Kamar</label>
        <input type="text" name="nomor_kamar" maxlength="10"
               class="form-control"
               value="{{ old('nomor_kamar', $kamar->nomor_kamar ?? '') }}"
               required>
        @error('nomor_kamar') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Lantai</label>
        <input type="number" name="lantai" min="1" max="255"
               class="form-control"
               value="{{ old('lantai', $kamar->lantai ?? '') }}"
               required>
        @error('lantai') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status Kamar</label>
    <select name="status_kamar" class="form-select" required>
        @php
            $statusTerpilih = old(
                'status_kamar',
                $kamar->status_kamar ?? 'Tersedia'
            );
        @endphp

        @foreach (['Tersedia', 'Dipesan', 'Terisi', 'Kotor', 'Sedang Dibersihkan'] as $status)
            <option value="{{ $status }}"
                {{ $statusTerpilih == $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('status_kamar') <div class="text-danger">{{ $message }}</div> @enderror
</div>
