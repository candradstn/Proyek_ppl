@extends('layouts.app')

@section('title', 'Booking Kamar Online')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header"><strong>Form Pemesanan (DP 30%)</strong></div>
        <div class="card-body">
            <form method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK KTP (16 Digit)</label>
                        <input type="text" name="nik_ktp" maxlength="16"
                               class="form-control @error('nik_ktp') is-invalid @enderror"
                               value="{{ old('nik_ktp', $tamu->nik_ktp ?? '') }}" required>
                        @error('nik_ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap"
                               class="form-control @error('nama_lengkap') is-invalid @enderror"
                               value="{{ old('nama_lengkap', $tamu->nama_lengkap ?? $user->name) }}" required>
                        @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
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
                        <label class="form-label">Metode Pembayaran DP</label>
                        <select name="id_metode_bayar_awal" id="metodeBayarSelect"
                                class="form-select @error('id_metode_bayar_awal') is-invalid @enderror" required>
                            <option value="" data-tipe="" data-rekening="">-- Pilih Metode --</option>
                            @foreach ($metodes as $m)
                                @php
                                    $isQris = str_contains(strtolower($m->nama_metode), 'qris');
                                @endphp
                                <option value="{{ $m->id_metode }}"
                                        data-tipe="{{ $isQris ? 'qris' : 'transfer' }}"
                                        data-rekening="{{ $m->nomor_rekening ?? '' }}"
                                        {{ old('id_metode_bayar_awal') == $m->id_metode ? 'selected' : '' }}>
                                    {{ $m->nama_metode }} {{ $m->nomor_rekening ? '(' . $m->nomor_rekening . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_metode_bayar_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $tamu->alamat ?? '') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Check-In Rencana</label>
                        <input type="date" name="tgl_checkin_rencana"
                               min="{{ now()->toDateString() }}"
                               class="form-control @error('tgl_checkin_rencana') is-invalid @enderror"
                               value="{{ old('tgl_checkin_rencana', now()->toDateString()) }}" required>
                        @error('tgl_checkin_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Check-Out Rencana</label>
                        <input type="date" name="tgl_checkout_rencana"
                               min="{{ now()->addDay()->toDateString() }}"
                               class="form-control @error('tgl_checkout_rencana') is-invalid @enderror"
                               value="{{ old('tgl_checkout_rencana', now()->addDay()->toDateString()) }}" required>
                        @error('tgl_checkout_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Pilih Kamar Dikelompokkan Per Tipe (Adaptif Dark & Light Mode) --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">
                            Pilih Kamar (Bisa lebih dari 1 untuk keluarga/rombongan)
                        </label>
                        <span id="statusCekTanggal" class="small text-body-secondary">Mengecek ketersediaan...</span>
                    </div>
                    @error('kamar_ids') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    @php
                        $kamarsByTipe = $kamars->groupBy(fn ($k) => $k->tipeKamar->nama_tipe ?? 'Lainnya');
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
                                        <div class="form-check border rounded p-2 bg-body text-body kamar-card"
                                             data-kamar-card="{{ $k->id_kamar }}">
                                            <input class="form-check-input ms-1" type="checkbox" name="kamar_ids[]"
                                                   value="{{ $k->id_kamar }}" id="kamar_{{ $k->id_kamar }}"
                                                   data-harga="{{ $k->tipeKamar->harga_per_malam ?? 0 }}"
                                                   {{ in_array($k->id_kamar, old('kamar_ids', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-2 w-100" for="kamar_{{ $k->id_kamar }}">
                                                <div class="d-flex justify-content-between align-items-center pe-1">
                                                    <strong>Kamar {{ $k->nomor_kamar }}</strong>
                                                    <span class="badge bg-success-subtle text-success-emphasis kamar-status-badge"
                                                          data-badge="{{ $k->id_kamar }}">Tersedia</span>
                                                </div>
                                                <span class="text-body-secondary small kamar-alasan"
                                                      data-alasan="{{ $k->id_kamar }}"></span>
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

                {{-- Kotak Ringkasan Biaya & DP 30% --}}
                <div class="card bg-body-tertiary border mb-3">
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between small">
                            <span>Lama Menginap:</span>
                            <strong id="calcMalam">1 malam</strong>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span>Total Harga Kamar:</span>
                            <strong id="calcTotal">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between small text-primary">
                            <span>Wajib Bayar DP (30%):</span>
                            <strong id="calcDp">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between small text-body-secondary">
                            <span>Sisa Pelunasan saat Check-In (70%):</span>
                            <span id="calcSisa">Rp 0</span>
                        </div>
                    </div>
                </div>

                {{-- Panel Info Instruksi Bayar (QRIS / Rekening) --}}
                <div id="infoPembayaranBox" class="alert alert-info d-none mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center d-none" id="qrisPreviewWrap">
                            <img src="{{ asset('images/qris-hotel.png') }}" alt="Kode QRIS Hotel"
                                 class="img-thumbnail" style="max-width: 180px;"
                                 onerror="this.style.display='none'; document.getElementById('qrisFallback').classList.remove('d-none');">
                            <div id="qrisFallback" class="d-none border rounded p-3 bg-body text-body small">
                                <strong>QRIS HOTEL</strong><br>
                                NMID: ID1026000123456<br>
                                <span class="text-body-secondary">(Taruh gambar QRIS di <code>public/images/qris-hotel.png</code>)</span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <strong id="judulInstruksiBayar">Instruksi Pembayaran DP</strong>
                            <p class="mb-1 small" id="detailInstruksiBayar"></p>
                            <div class="small">Nominal DP (30%) yang harus dibayar: <strong id="ringkasanDpText">Rp 0</strong></div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Bukti Bayar DP 30% (JPG, PNG, PDF - Maks 2 MB)</label>
                    <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf"
                           class="form-control @error('bukti_bayar') is-invalid @enderror" required>
                    @error('bukti_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary" {{ $kamars->isEmpty() ? 'disabled' : '' }}>
                    Kirim Reservasi Online
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><strong>Riwayat Reservasi Saya</strong></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Tanggal In - Out</th>
                            <th>Kamar</th>
                            <th>Total Kamar</th>
                            <th>DP (30%)</th>
                            <th>Sisa (70%)</th>
                            <th>Status Bayar</th>
                            <th>Status Reservasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $r)
                            @php
                                $badgeClass = match ($r->status_reservasi) {
                                    'Pending'    => 'bg-warning text-dark',
                                    'Confirmed'  => 'bg-primary',
                                    'Checked-In' => 'bg-info text-dark',
                                    'Selesai'    => 'bg-success',
                                    'Batal'      => 'bg-danger',
                                    default      => 'bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ $r->kode_booking }}</strong></td>
                                <td>{{ $r->tgl_checkin_rencana }} s/d {{ $r->tgl_checkout_rencana }}</td>
                                <td>
                                    @foreach ($r->detailReservasi as $d)
                                        <span class="badge bg-body-secondary text-body border">{{ $d->kamar->nomor_kamar ?? '-' }}</span>
                                    @endforeach
                                </td>
                                <td>{{ numberToRupiah($r->total_harga_kamar) }}</td>
                                <td>{{ numberToRupiah($r->nominal_bayar_awal) }}</td>
                                <td>{{ numberToRupiah($r->sisa_tagihan_kamar) }}</td>
                                <td>{{ $r->status_bayar_kamar }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ $r->status_reservasi }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3 text-body-secondary">Belum ada riwayat reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkInInput = document.querySelector('input[name="tgl_checkin_rencana"]');
    const checkOutInput = document.querySelector('input[name="tgl_checkout_rencana"]');
    const kamarCheckboxes = document.querySelectorAll('input[name="kamar_ids[]"]');
    const metodeSelect = document.getElementById('metodeBayarSelect');
    const statusCekEl = document.getElementById('statusCekTanggal');
    const cekUrl = "{{ route('kamar.cek-tersedia') }}";

    const calcMalam = document.getElementById('calcMalam');
    const calcTotal = document.getElementById('calcTotal');
    const calcDp = document.getElementById('calcDp');
    const calcSisa = document.getElementById('calcSisa');

    const infoBox = document.getElementById('infoPembayaranBox');
    const qrisWrap = document.getElementById('qrisPreviewWrap');
    const judulBayar = document.getElementById('judulInstruksiBayar');
    const detailBayar = document.getElementById('detailInstruksiBayar');
    const ringkasanDp = document.getElementById('ringkasanDpText');

    function formatRp(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function hitungMalam() {
        if (!checkInInput?.value || !checkOutInput?.value) return 1;
        const t1 = new Date(checkInInput.value + 'T00:00:00');
        const t2 = new Date(checkOutInput.value + 'T00:00:00');
        const diff = Math.round((t2 - t1) / (1000 * 60 * 60 * 24));
        return diff > 0 ? diff : 1;
    }

    async function cekKetersediaanKamar() {
        const checkin = checkInInput?.value;
        const checkout = checkOutInput?.value;

        if (!checkin || !checkout || checkout <= checkin) {
            if (statusCekEl) {
                statusCekEl.textContent = 'Tanggal check-out harus setelah tanggal check-in.';
                statusCekEl.className = 'small text-danger';
            }
            return;
        }

        if (statusCekEl) {
            statusCekEl.textContent = 'Mengecek ketersediaan kamar...';
            statusCekEl.className = 'small text-body-secondary';
        }

        try {
            const res = await fetch(`${cekUrl}?checkin=${encodeURIComponent(checkin)}&checkout=${encodeURIComponent(checkout)}`);
            const data = await res.json();
            const tidakTersedia = data.tidak_tersedia || {};

            let jumlahTersedia = 0;
            kamarCheckboxes.forEach(cb => {
                const id = cb.value;
                const card = document.querySelector(`[data-kamar-card="${id}"]`);
                const badge = document.querySelector(`[data-badge="${id}"]`);
                const alasanEl = document.querySelector(`[data-alasan="${id}"]`);

                if (tidakTersedia[id]) {
                    cb.checked = false;
                    cb.disabled = true;
                    card?.classList.add('opacity-50', 'bg-body-secondary');
                    card?.classList.remove('bg-body');
                    if (badge) {
                        badge.textContent = 'Tidak Tersedia';
                        badge.className = 'badge bg-danger-subtle text-danger-emphasis kamar-status-badge';
                    }
                    if (alasanEl) alasanEl.textContent = tidakTersedia[id];
                } else {
                    jumlahTersedia++;
                    cb.disabled = false;
                    card?.classList.remove('opacity-50', 'bg-body-secondary');
                    card?.classList.add('bg-body');
                    if (badge) {
                        badge.textContent = 'Tersedia';
                        badge.className = 'badge bg-success-subtle text-success-emphasis kamar-status-badge';
                    }
                    if (alasanEl) alasanEl.textContent = '';
                }
            });

            if (statusCekEl) {
                statusCekEl.textContent = `${jumlahTersedia} kamar tersedia untuk tanggal ini`;
                statusCekEl.className = 'small text-success';
            }
            updateRingkasan();
        } catch (err) {
            if (statusCekEl) {
                statusCekEl.textContent = 'Gagal memuat ketersediaan kamar.';
                statusCekEl.className = 'small text-danger';
            }
        }
    }

    function updateRingkasan() {
        const malam = hitungMalam();
        let hargaPerMalam = 0;

        kamarCheckboxes.forEach(cb => {
            if (cb.checked && !cb.disabled) {
                hargaPerMalam += parseInt(cb.dataset.harga || 0, 10);
            }
        });

        const total = hargaPerMalam * malam;
        const dp = Math.round(total * 0.3);
        const sisa = Math.max(0, total - dp);

        calcMalam.textContent = malam + ' malam';
        calcTotal.textContent = formatRp(total);
        calcDp.textContent = formatRp(dp);
        calcSisa.textContent = formatRp(sisa);
        if (ringkasanDp) ringkasanDp.textContent = formatRp(dp);

        updateMetodeInfo();
    }

    function updateMetodeInfo() {
        if (!metodeSelect || !metodeSelect.value) {
            infoBox?.classList.add('d-none');
            return;
        }

        const opt = metodeSelect.options[metodeSelect.selectedIndex];
        const tipe = opt.dataset.tipe;
        const rek = opt.dataset.rekening;

        infoBox.classList.remove('d-none');
        if (tipe === 'qris') {
            qrisWrap.classList.remove('d-none');
            judulBayar.textContent = 'Pembayaran via QRIS';
            detailBayar.textContent = 'Scan kode QRIS di samping menggunakan aplikasi mobile banking atau e-wallet, lalu unggah bukti pembayarannya.';
        } else {
            qrisWrap.classList.add('d-none');
            judulBayar.textContent = 'Pembayaran via ' + opt.text.trim();
            detailBayar.textContent = rek
                ? 'Silakan transfer ke nomor rekening ' + rek + ' lalu unggah bukti transfer.'
                : 'Silakan lakukan pembayaran sesuai metode yang dipilih lalu unggah bukti pembayarannya.';
        }
    }

    checkInInput?.addEventListener('change', () => { cekKetersediaanKamar(); updateRingkasan(); });
    checkOutInput?.addEventListener('change', () => { cekKetersediaanKamar(); updateRingkasan(); });
    kamarCheckboxes.forEach(cb => cb.addEventListener('change', updateRingkasan));
    metodeSelect?.addEventListener('change', updateRingkasan);

    cekKetersediaanKamar();
    updateRingkasan();
});
</script>
@endsection
