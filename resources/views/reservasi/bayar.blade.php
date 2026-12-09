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
                    @endphp
                    <div class="p-3 mb-3 rounded border bg-body-secondary">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Kamar Dipesan:</span>
                            <strong>{{ $reservasi->detailReservasi->map(fn($d) => 'Kamar ' . ($d->kamar->nomor_kamar ?? '-'))->implode(', ') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Lama Menginap:</span>
                            <strong>{{ $jumlahMalam }} malam ({{ $reservasi->tgl_checkin_rencana }} s/d {{ $reservasi->tgl_checkout_rencana }})</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Harga Kamar:</span>
                            <strong>Rp {{ number_format($reservasi->total_harga_kamar, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between text-primary fw-bold mb-1">
                            <span>Wajib Bayar DP (30%):</span>
                            <span>Rp {{ number_format($reservasi->nominal_bayar_awal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small">
                            <span>Sisa Pelunasan saat Check-In (70%):</span>
                            <span>Rp {{ number_format($reservasi->sisa_tagihan_kamar, 0, ',', '.') }}</span>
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
                                            {{ old('id_metode_bayar_awal') == $metode->id_metode ? 'selected' : '' }}>
                                        {{ $metode->nama_metode }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_metode_bayar_awal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Box Dinamis QRIS / Transfer BCA --}}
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
                                        Nominal DP (30%) yang harus dibayar:
                                        <strong>Rp {{ number_format($reservasi->nominal_bayar_awal, 0, ',', '.') }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="box-bca" class="alert alert-info d-none mb-3">
                            <h6 class="fw-bold mb-1">Pembayaran via Transfer BCA (1234567890 a.n. Hotel California)</h6>
                            <p class="mb-2 small">
                                Silakan transfer ke nomor rekening <strong>1234567890 a.n. Hotel California</strong> lalu unggah bukti transfer.
                            </p>
                            <p class="mb-0">
                                Nominal DP (30%) yang harus dibayar:
                                <strong>Rp {{ number_format($reservasi->nominal_bayar_awal, 0, ',', '.') }}</strong>
                            </p>
                        </div>

                        <div id="box-lainnya" class="alert alert-info d-none mb-3">
                            <h6 class="fw-bold mb-1" id="judul-metode-lain">Instruksi Pembayaran</h6>
                            <p class="mb-0">
                                Nominal DP (30%) yang harus dibayar:
                                <strong>Rp {{ number_format($reservasi->nominal_bayar_awal, 0, ',', '.') }}</strong>
                            </p>
                        </div>

                        <div class="mb-4">
                            <label for="bukti_bayar" class="form-label fw-semibold">
                                Upload Bukti Bayar DP 30% (JPG, PNG, PDF - Maks 2 MB)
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

<script>
    // Toggle tampilan instruksi QRIS vs BCA
    const selectMetode = document.getElementById('id_metode_bayar_awal');
    const boxQris = document.getElementById('box-qris');
    const boxBca = document.getElementById('box-bca');
    const boxLainnya = document.getElementById('box-lainnya');
    const judulLain = document.getElementById('judul-metode-lain');

    function updateInstruksiBayar() {
        const opt = selectMetode.options[selectMetode.selectedIndex];
        const nama = (opt?.dataset?.nama || '').toLowerCase();

        boxQris.classList.add('d-none');
        boxBca.classList.add('d-none');
        boxLainnya.classList.add('d-none');

        if (!nama) return;

        if (nama.includes('qris')) {
            boxQris.classList.remove('d-none');
        } else if (nama.includes('bca') || nama.includes('transfer')) {
            boxBca.classList.remove('d-none');
        } else {
            judulLain.textContent = 'Pembayaran via ' + opt.text.trim();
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
@endsection
