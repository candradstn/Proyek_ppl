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

                    {{-- ================= [BARU] SELECT METODE DENGAN DATA QRIS / REKENING ================= --}}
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
                    {{-- ================= [AKHIR BARU] ================= --}}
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

                <div class="mb-3">
                    <label class="form-label">Pilih Kamar Tersedia (Bisa Lebih dari 1)</label>
                    @error('kamar_ids') <div class="text-danger small mb-1">{{ $message }}</div> @enderror
                    <div class="row">
                        @forelse ($kamars as $k)
                            <div class="col-md-4 mb-2">
                                <div class="form-check border rounded p-2">
                                    {{-- [BARU] Tambahan atribut data-harga di checkbox kamar --}}
                                    <input class="form-check-input ms-1" type="checkbox" name="kamar_ids[]"
                                           value="{{ $k->id_kamar }}" id="kamar_{{ $k->id_kamar }}"
                                           data-harga="{{ $k->tipeKamar->harga_per_malam ?? 0 }}"
                                           {{ in_array($k->id_kamar, old('kamar_ids', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label ms-2" for="kamar_{{ $k->id_kamar }}">
                                        <strong>Kamar {{ $k->nomor_kamar }}</strong> ({{ $k->tipeKamar->nama_tipe ?? '-' }})<br>
                                        <span class="text-muted small">{{ numberToRupiah($k->tipeKamar->harga_per_malam ?? 0) }} / malam</span>
                                    </label>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning mb-0">Tidak ada kamar yang berstatus Tersedia saat ini.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ================= [BARU] KOTAK RINGKASAN BIAYA & DP 30% ================= --}}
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
                        <div class="d-flex justify-content-between small text-muted">
                            <span>Sisa Pelunasan saat Check-In (70%):</span>
                            <span id="calcSisa">Rp 0</span>
                        </div>
                    </div>
                </div>
                {{-- ================= [AKHIR BARU] ================= --}}

                {{-- ================= [BARU] PANEL INFO INSTRUKSI BAYAR (QRIS / REKENING) ================= --}}
                <div id="infoPembayaranBox" class="alert alert-info d-none mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center d-none" id="qrisPreviewWrap">
                            <img src="{{ asset('images/qris-hotel.png') }}" alt="Kode QRIS Hotel"
                                 class="img-thumbnail" style="max-width: 180px;"
                                 onerror="this.style.display='none'; document.getElementById('qrisFallback').classList.remove('d-none');">
                            <div id="qrisFallback" class="d-none border rounded p-3 bg-white text-dark small">
                                <strong>QRIS HOTEL</strong><br>
                                NMID: ID1026000123456<br>
                                <span class="text-muted">(Taruh gambar QRIS di <code>public/images/qris-hotel.png</code>)</span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <strong id="judulInstruksiBayar">Instruksi Pembayaran DP</strong>
                            <p class="mb-1 small" id="detailInstruksiBayar"></p>
                            <div class="small">Nominal DP (30%) yang harus dibayar: <strong id="ringkasanDpText">Rp 0</strong></div>
                        </div>
                    </div>
                </div>
                {{-- ================= [AKHIR BARU] ================= --}}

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
            <table class="table table-striped mb-0">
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
                        <tr>
                            <td><strong>{{ $r->kode_booking }}</strong></td>
                            <td>{{ $r->tgl_checkin_rencana }} s/d {{ $r->tgl_checkout_rencana }}</td>
                            <td>
                                @foreach ($r->detailReservasi as $d)
                                    <span class="badge bg-light text-dark border">{{ $d->kamar->nomor_kamar ?? '-' }}</span>
                                @endforeach
                            </td>
                            <td>{{ numberToRupiah($r->total_harga_kamar) }}</td>
                            <td>{{ numberToRupiah($r->nominal_bayar_awal) }}</td>
                            <td>{{ numberToRupiah($r->sisa_tagihan_kamar) }}</td>
                            <td>{{ $r->status_bayar_kamar }}</td>
                            <td><span class="badge bg-secondary">{{ $r->status_reservasi }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-3">Belum ada riwayat reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================= [BARU] SCRIPT KALKULATOR DP 30% & INFO QRIS/REKENING ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkInInput = document.querySelector('input[name="tgl_checkin_rencana"]');
    const checkOutInput = document.querySelector('input[name="tgl_checkout_rencana"]');
    const kamarCheckboxes = document.querySelectorAll('input[name="kamar_ids[]"]');
    const metodeSelect = document.getElementById('metodeBayarSelect');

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

    function updateRingkasan() {
        const malam = hitungMalam();
        let hargaPerMalam = 0;

        kamarCheckboxes.forEach(cb => {
            if (cb.checked) {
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

    checkInInput?.addEventListener('change', updateRingkasan);
    checkOutInput?.addEventListener('change', updateRingkasan);
    kamarCheckboxes.forEach(cb => cb.addEventListener('change', updateRingkasan));
    metodeSelect?.addEventListener('change', updateRingkasan);

    updateRingkasan();
});
</script>
{{-- ================= [AKHIR BARU] ================= --}}
@endsection
