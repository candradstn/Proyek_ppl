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

@php
    $daftarSlotFoto = [
        'foto'   => 'Foto 1 (Foto Utama / Katalog)',
        'foto_2' => 'Foto 2 (Galeri Detail)',
        'foto_3' => 'Foto 3 (Galeri Detail)',
        'foto_4' => 'Foto 4 (Galeri Detail)',
        'foto_5' => 'Foto 5 (Galeri Detail)',
    ];
@endphp

<div class="mb-3">
    <label class="form-label fw-semibold">Foto Kamar (Maksimal 5 Foto)</label>
    <div class="form-text mb-2">
        Opsional. Format JPG, PNG, atau WEBP (maks. 2 MB per foto). Jika dikosongkan, katalog &amp; detail akan memakai foto bawaan.
    </div>

    <div class="row g-3">
        @foreach ($daftarSlotFoto as $kolom => $labelFoto)
            <div class="col-md-6">
                <div class="border rounded p-2 h-100">
                    <label for="{{ $kolom }}" class="form-label small fw-semibold">{{ $labelFoto }}</label>
                    <input type="file" name="{{ $kolom }}" id="{{ $kolom }}" class="form-control form-control-sm"
                           accept=".jpg,.jpeg,.png,.webp">
                    @error($kolom)
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @if (isset($kamar) && $kamar->$kolom)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $kamar->$kolom) }}"
                                 alt="{{ $labelFoto }} kamar {{ $kamar->nomor_kamar }}"
                                 class="rounded border"
                                 style="width: 140px; height: 95px; object-fit: cover;">
                            <div class="small text-muted">Foto saat ini</div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
