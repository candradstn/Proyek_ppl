@extends('layouts.app')

@section('title', 'Kelola Reservasi')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header"><strong>Buat Reservasi Di Tempat (Walk-in — Langsung Lunas 100%)</strong></div>
        <div class="card-body">
            <form method="POST" action="{{ route('reservasi.walkin.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pilih Tamu</label>
                        <select name="id_tamu" class="form-select @error('id_tamu') is-invalid @enderror" required>
                            <option value="">-- Pilih Tamu --</option>
                            @foreach ($tamus as $t)
                                <option value="{{ $t->id_tamu }}" {{ old('id_tamu') == $t->id_tamu ? 'selected' : '' }}>
                                    {{ $t->nama_lengkap }} ({{ $t->nik_ktp }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_tamu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Check-In Rencana</label>
                        <input type="date" name="tgl_checkin_rencana" min="{{ now()->toDateString() }}"
                               class="form-control @error('tgl_checkin_rencana') is-invalid @enderror"
                               value="{{ old('tgl_checkin_rencana', now()->toDateString()) }}" required>
                        @error('tgl_checkin_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Check-Out Rencana</label>
                        <input type="date" name="tgl_checkout_rencana" min="{{ now()->addDay()->toDateString() }}"
                               class="form-control @error('tgl_checkout_rencana') is-invalid @enderror"
                               value="{{ old('tgl_checkout_rencana', now()->addDay()->toDateString()) }}" required>
                        @error('tgl_checkout_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran Lunas</label>
                    <select name="id_metode_bayar_awal" class="form-select @error('id_metode_bayar_awal') is-invalid @enderror" required>
                        <option value="">-- Pilih Metode --</option>
                        @foreach ($metodes as $m)
                            <option value="{{ $m->id_metode }}" {{ old('id_metode_bayar_awal') == $m->id_metode ? 'selected' : '' }}>
                                {{ $m->nama_metode }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_metode_bayar_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Pilih Kamar Dikelompokkan Per Tipe (Adaptif Dark & Light Mode) --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">
                            Pilih Kamar (Bisa lebih dari 1 untuk keluarga/rombongan)
                        </label>
                        <span id="wlStatusCekTanggal" class="small text-body-secondary">Mengecek ketersediaan...</span>
                    </div>
                    @error('kamar_ids') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    @php
                        $kamarsByTipe = $kamars->groupBy(function ($k) {
                            return $k->tipeKamar->nama_tipe ?? 'Lainnya';
                        });
                    @endphp

                    @forelse ($kamarsByTipe as $namaTipe => $listKamar)
                        @php $hargaTipe = $listKamar->first()->tipeKamar->harga_per_malam ?? 0; @endphp
                        <div class="border rounded p-3 mb-3 bg-body-tertiary">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="text-primary">{{ $namaTipe }}</strong>
                                <span class="badge bg-primary-subtle text-primary-emphasis border">
                                    {{ numberToRupiah($hargaTipe) }} / malam
                                </span>
                            </div>
                            <div class="row">
                                @foreach ($listKamar as $k)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check border rounded p-2 bg-body text-body"
                                             data-wl-card="{{ $k->id_kamar }}">
                                            <input class="form-check-input ms-1" type="checkbox" name="kamar_ids[]"
                                                   value="{{ $k->id_kamar }}" id="wl_kamar_{{ $k->id_kamar }}"
                                                   data-harga="{{ $k->tipeKamar->harga_per_malam ?? 0 }}"
                                                   {{ in_array($k->id_kamar, old('kamar_ids', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-2 w-100" for="wl_kamar_{{ $k->id_kamar }}">
                                                <div class="d-flex justify-content-between align-items-center pe-1">
                                                    <strong>Kamar {{ $k->nomor_kamar }}</strong>
                                                    <span class="badge bg-success-subtle text-success-emphasis"
                                                          data-wl-badge="{{ $k->id_kamar }}">Tersedia</span>
                                                </div>
                                                <span class="text-body-secondary small" data-wl-alasan="{{ $k->id_kamar }}"></span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning mb-0">Belum ada data kamar.</div>
                    @endforelse
                </div>

                <div class="card bg-body-tertiary border mb-3">
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between small">
                            <span>Lama Menginap:</span>
                            <strong id="wlMalam">1 malam</strong>
                        </div>
                        <div class="d-flex justify-content-between small text-success">
                            <span>Total Dibayar Lunas (100%):</span>
                            <strong id="wlTotal">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success" {{ $kamars->isEmpty() ? 'disabled' : '' }}>
                    Simpan & Tandai Lunas
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Daftar Seluruh Reservasi</strong>
            <form method="GET" action="{{ route('reservasi.index') }}" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['Pending', 'Confirmed', 'Checked-In', 'Selesai', 'Batal'] as $st)
                        <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tamu</th>
                            <th>Jalur</th>
                            <th>Kamar</th>
                            <th>Total / Bayar Awal / Sisa</th>
                            <th>Bukti DP</th>
                            <th>Status Bayar</th>
                            <th>Status</th>
                            <th>Verifikasi DP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservasis as $r)
                            @php
                                if ($r->status_reservasi === 'Pending') {
                                    $badgeClass = 'bg-warning text-dark';
                                } elseif ($r->status_reservasi === 'Confirmed') {
                                    $badgeClass = 'bg-primary';
                                } elseif ($r->status_reservasi === 'Checked-In') {
                                    $badgeClass = 'bg-info text-dark';
                                } elseif ($r->status_reservasi === 'Selesai') {
                                    $badgeClass = 'bg-success';
                                } elseif ($r->status_reservasi === 'Batal') {
                                    $badgeClass = 'bg-danger';
                                } else {
                                    $badgeClass = 'bg-secondary';
                                }
                            @endphp
                            <tr>
                                <td><strong>{{ $r->kode_booking }}</strong></td>
                                <td>{{ $r->tamu->nama_lengkap ?? '-' }}</td>
                                <td>{{ $r->channel->nama_channel ?? '-' }}</td>
                                <td>
                                    @foreach ($r->detailReservasi as $d)
                                        <span class="badge bg-body-secondary text-body border">{{ $d->kamar->nomor_kamar ?? '-' }}</span>
                                    @endforeach
                                </td>
                                <td class="small">
                                    Total: {{ numberToRupiah($r->total_harga_kamar) }}<br>
                                    Awal: {{ numberToRupiah($r->nominal_bayar_awal) }}<br>
                                    Sisa: <strong>{{ numberToRupiah($r->sisa_tagihan_kamar) }}</strong>
                                </td>
                                <td>
                                    @if ($r->bukti_bayar)
                                        <a href="{{ asset('storage/' . $r->bukti_bayar) }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat</a>
                                    @else
                                        <span class="text-body-secondary small">-</span>
                                    @endif
                                </td>
                                <td>{{ $r->status_bayar_kamar }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ $r->status_reservasi }}</span></td>
                                <td>
                                    @if ($r->status_reservasi === 'Pending')
                                        <form method="POST" action="{{ route('reservasi.verifikasi', $r->id_reservasi) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="keputusan" value="setujui">
                                            <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('reservasi.verifikasi', $r->id_reservasi) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="keputusan" value="tolak">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    @else
                                        <span class="text-body-secondary small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-3 text-body-secondary">Belum ada data reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $reservasis->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkInInput = document.querySelector('input[name="tgl_checkin_rencana"]');
    const checkOutInput = document.querySelector('input[name="tgl_checkout_rencana"]');
    const kamarCheckboxes = document.querySelectorAll('input[name="kamar_ids[]"]');
    const wlMalam = document.getElementById('wlMalam');
    const wlTotal = document.getElementById('wlTotal');
    const statusCekEl = document.getElementById('wlStatusCekTanggal');
    const cekUrl = "{{ route('kamar.cek-tersedia') }}";

    function formatRp(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    async function cekKetersediaanWalkIn() {
        const checkin = checkInInput?.value;
        const checkout = checkOutInput?.value;

        if (!checkin || !checkout || checkout <= checkin) {
            if (statusCekEl) {
                statusCekEl.textContent = 'Tanggal check-out harus setelah tanggal check-in.';
                statusCekEl.className = 'small text-danger';
            }
            return;
        }

        try {
            const res = await fetch(`${cekUrl}?checkin=${encodeURIComponent(checkin)}&checkout=${encodeURIComponent(checkout)}`);
            const data = await res.json();
            const tidakTersedia = data.tidak_tersedia || {};

            let jumlahTersedia = 0;
            kamarCheckboxes.forEach(cb => {
                const id = cb.value;
                const card = document.querySelector(`[data-wl-card="${id}"]`);
                const badge = document.querySelector(`[data-wl-badge="${id}"]`);
                const alasanEl = document.querySelector(`[data-wl-alasan="${id}"]`);

                if (tidakTersedia[id]) {
                    cb.checked = false;
                    cb.disabled = true;
                    card?.classList.add('opacity-50', 'bg-body-secondary');
                    card?.classList.remove('bg-body');
                    if (badge) {
                        badge.textContent = 'Tidak Tersedia';
                        badge.className = 'badge bg-danger-subtle text-danger-emphasis';
                    }
                    if (alasanEl) alasanEl.textContent = tidakTersedia[id];
                } else {
                    jumlahTersedia++;
                    cb.disabled = false;
                    card?.classList.remove('opacity-50', 'bg-body-secondary');
                    card?.classList.add('bg-body');
                    if (badge) {
                        badge.textContent = 'Tersedia';
                        badge.className = 'badge bg-success-subtle text-success-emphasis';
                    }
                    if (alasanEl) alasanEl.textContent = '';
                }
            });

            if (statusCekEl) {
                statusCekEl.textContent = `${jumlahTersedia} kamar tersedia untuk tanggal ini`;
                statusCekEl.className = 'small text-success';
            }
            hitungWalkIn();
        } catch (err) {
            if (statusCekEl) {
                statusCekEl.textContent = 'Gagal memuat ketersediaan kamar.';
                statusCekEl.className = 'small text-danger';
            }
        }
    }

    function hitungWalkIn() {
        let malam = 1;
        if (checkInInput?.value && checkOutInput?.value) {
            const t1 = new Date(checkInInput.value + 'T00:00:00');
            const t2 = new Date(checkOutInput.value + 'T00:00:00');
            const diff = Math.round((t2 - t1) / (1000 * 60 * 60 * 24));
            malam = diff > 0 ? diff : 1;
        }

        let hargaPerMalam = 0;
        kamarCheckboxes.forEach(cb => {
            if (cb.checked && !cb.disabled) hargaPerMalam += parseInt(cb.dataset.harga || 0, 10);
        });

        wlMalam.textContent = malam + ' malam';
        wlTotal.textContent = formatRp(hargaPerMalam * malam);
    }

    checkInInput?.addEventListener('change', () => { cekKetersediaanWalkIn(); hitungWalkIn(); });
    checkOutInput?.addEventListener('change', () => { cekKetersediaanWalkIn(); hitungWalkIn(); });
    kamarCheckboxes.forEach(cb => cb.addEventListener('change', hitungWalkIn));

    cekKetersediaanWalkIn();
    hitungWalkIn();
});
</script>
@endsection
