@extends('layouts.public')

@section('content')
<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="alert alert-warning d-flex justify-content-between align-items-center shadow-sm">
                <span>
                    <i class="bi bi-hourglass-split me-2"></i>
                    Kamar berhasil dikunci untuk Anda. Selesaikan pembayaran DP sebelum waktu habis:
                </span>
                <strong id="countdown" class="fs-5 font-monospace">15:00</strong>
            </div>

            <div class="card bg-body shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Pembayaran DP Reservasi</h5>
                    <span class="badge bg-primary">{{ $reservasi->kode_booking }}</span>
                </div>

                <div class="card-body">
                    {{-- Ringkasan Biaya (sama seperti form depan) --}}
                    @php
                        $jumlahMalam = $reservasi->jumlah_malam ?? max(1, \Carbon\Carbon::parse($reservasi->tgl_checkin_rencana)->diffInDays(\Carbon\Carbon::parse($reservasi->tgl_checkout_rencana)));
                        $persenDp = $reservasi->total_harga_kamar > 0
                            ? (int) round(($reservasi->nominal_bayar_awal / $reservasi->total_harga_kamar) * 100)
                            : (int) ($reservasi->channel->persen_bayar_awal ?? 30);
                        $persenSisa = max(0, 100 - $persenDp);
                    @endphp
                    <div class="p-3 mb-3 rounded border bg-body-secondary">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Kamar Dipesan:</span>
                            <strong>{{ $reservasi->detailReservasi->map(function ($d) { return 'Kamar ' . ($d->kamar->nomor_kamar ?? '-'); })->implode(', ') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Lama Menginap:</span>
                            <strong>{{ $jumlahMalam }} malam ({{ $reservasi->tgl_checkin_rencana }} s/d {{ $reservasi->tgl_checkout_rencana }})</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Harga Kamar:</span>
                            <strong>{{ numberToRupiah($reservasi->total_harga_kamar) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between text-primary fw-bold mb-1">
                            <span>Wajib Bayar DP ({{ $persenDp }}%):</span>
                            <span>{{ numberToRupiah($reservasi->nominal_bayar_awal) }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small">
                            <span>Sisa Pelunasan saat Check-In ({{ $persenSisa }}%):</span>
                            <span>{{ numberToRupiah($reservasi->sisa_tagihan_kamar) }}</span>
                        </div>
                    </div>

                    <form action="{{ route('booking.bayar.store', $reservasi->kode_booking) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="id_metode_bayar_awal" class="form-label fw-semibold">Metode Pembayaran DP</label>
                            <select name="id_metode_bayar_awal" id="id_metode_bayar_awal"
                                    class="form-select @error('id_metode_bayar_awal') is-invalid @enderror" required>
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                @foreach ($metodes as $metode)
                                    <option value="{{ $metode->id_metode }}"
                                            data-nama="{{ strtolower($metode->nama_metode) }}"
                                            data-rekening="{{ $metode->nomor_rekening ?? '' }}"
                                            {{ old('id_metode_bayar_awal') == $metode->id_metode ? 'selected' : '' }}>
                                        {{ $metode->nama_metode }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_metode_bayar_awal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Box Dinamis Instruksi Pembayaran --}}
                        <div id="box-qris" class="alert alert-info d-none mb-3">
                            <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                                {{-- Sesuaikan nama file gambar QRIS dengan yang sebelumnya dipakai di booking.blade.php --}}
                                <img src="{{ asset('images/qris.png') }}"
                                     alt="QRIS Hotel California"
                                     class="rounded shadow-sm bg-white p-1"
                                     style="width: 170px; height: auto;">
                                <div>
                                    <h6 class="fw-bold mb-1">Pembayaran via QRIS</h6>
                                    <p class="mb-2 small">
                                        Scan kode QRIS di samping menggunakan aplikasi mobile banking atau e-wallet, lalu unggah bukti pembayarannya.
                                    </p>
                                    <p class="mb-0">
                                        Nominal DP ({{ $persenDp }}%) yang harus dibayar:
                                        <strong>{{ numberToRupiah($reservasi->nominal_bayar_awal) }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="box-lainnya" class="alert alert-info d-none mb-3">
                            <h6 class="fw-bold mb-1" id="judul-metode-lain">Instruksi Pembayaran</h6>
                            <p class="mb-2 small d-none" id="detail-rekening-wrap">
                                Silakan transfer ke nomor rekening <strong id="teks-rekening"></strong> lalu unggah bukti pembayaran.
                            </p>
                            <p class="mb-0">
                                Nominal DP ({{ $persenDp }}%) yang harus dibayar:
                                <strong>{{ numberToRupiah($reservasi->nominal_bayar_awal) }}</strong>
                            </p>
                        </div>

                        <div class="mb-4">
                            <label for="bukti_bayar" class="form-label fw-semibold">
                                Upload Bukti Bayar DP {{ $persenDp }}% (JPG, PNG, PDF - Maks 2 MB)
                            </label>
                            <input type="file" name="bukti_bayar" id="bukti_bayar"
                                   class="form-control @error('bukti_bayar') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.pdf" required>
                            @error('bukti_bayar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('reservasi.saya') }}" class="btn btn-outline-secondary">Bayar Nanti</a>
                            <button type="submit" id="btn-submit" class="btn btn-primary">
                                Kirim Bukti & Konfirmasi Reservasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle tampilan instruksi pembayaran sesuai metode dari database
    const selectMetode = document.getElementById('id_metode_bayar_awal');
    const boxQris = document.getElementById('box-qris');
    const boxLainnya = document.getElementById('box-lainnya');
    const judulLain = document.getElementById('judul-metode-lain');
    const detailRekeningWrap = document.getElementById('detail-rekening-wrap');
    const teksRekening = document.getElementById('teks-rekening');

    function updateInstruksiBayar() {
        const opt = selectMetode.options[selectMetode.selectedIndex];
        const nama = (opt?.dataset?.nama || '').toLowerCase();
        const label = (opt?.text || '').trim();
        const rekening = (opt?.dataset?.rekening || '').trim();

        boxQris.classList.add('d-none');
        boxLainnya.classList.add('d-none');
        detailRekeningWrap.classList.add('d-none');

        if (!nama) return;

        if (nama.includes('qris')) {
            boxQris.classList.remove('d-none');
        } else {
            judulLain.textContent = rekening
                ? 'Pembayaran via ' + label + ' (' + rekening + ')'
                : 'Pembayaran via ' + label;

            if (rekening) {
                teksRekening.textContent = rekening;
                detailRekeningWrap.classList.remove('d-none');
            }

            boxLainnya.classList.remove('d-none');
        }
    }

    selectMetode.addEventListener('change', updateInstruksiBayar);
    updateInstruksiBayar();

    // Countdown batas waktu 15 menit
    @if ($reservasi->expired_at)
    const expiredAt = new Date("{{ \Carbon\Carbon::parse($reservasi->expired_at)->toIso8601String() }}").getTime();
    const countdownEl = document.getElementById('countdown');
    const btnSubmit = document.getElementById('btn-submit');

    const timer = setInterval(() => {
        const distance = expiredAt - Date.now();
        if (distance <= 0) {
            clearInterval(timer);
            countdownEl.textContent = "00:00 (Kedaluwarsa)";
            btnSubmit.disabled = true;
            window.location.href = "{{ route('booking.index') }}";
            return;
        }
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        countdownEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    }, 1000);
    @endif
</script>
@endpush
