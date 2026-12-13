@extends('layouts.pelanggan')

@section('title', 'Bill Booking ' . $booking->kode_booking . " — Barber'Q")

@php
    $statusKelas = match ($booking->status) {
        'Terkonfirmasi' => 'bq-status--active',
        'Menunggu Konfirmasi' => 'bq-status--waiting',
        'Selesai' => 'bq-status--done',
        default => 'bq-status--cancel',
    };
    $tanggalPanjang = \Carbon\Carbon::parse($booking->jadwalCapster->tanggal)->locale('id')->translatedFormat('l, d F Y');
@endphp

@section('content')
    @include('pelanggan.partials.simple-nav', ['backUrl' => route('booking.index'), 'backLabel' => 'Beranda'])

    <main class="bq-page bq-bill">
        <div class="bq-bill__confetti" aria-hidden="true">
            <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
        </div>

        <div class="bq-container">
            <div class="bq-bill__main">
                <img class="bq-bill__logo" src="{{ asset('images/barberq/logo-full.png') }}" alt="Barber'Q">

                <p class="bq-eyebrow">Booking Diterima</p>
                <h1 class="bq-bill__title">Booking berhasil dibuat!</h1>

                <span class="bq-status {{ $statusKelas }}" role="status" style="margin-top: 16px;">
                    Status: {{ $booking->status }}
                </span>

                <p class="bq-bill__desc">
                    Simpan kode booking di bawah ini. Untuk mengonfirmasi pesanan, kirim rincian bill ke
                    WhatsApp Barber'Q dengan tombol hijau &mdash; admin akan segera meng-ACC jadwalmu.
                </p>

                <div class="bq-receipt" id="receipt-card">
                    <div class="bq-receipt__head">
                        <div>
                            <p class="bq-receipt__code-label">KODE BOOKING</p>
                            <p class="bq-receipt__code" id="kode-booking-text">{{ $booking->kode_booking }}</p>
                            <p class="bq-receipt__note">Tunjukkan kode ini saat datang ke barbershop.</p>
                        </div>

                        <button type="button" class="bq-copy" id="btn-salin-kode" data-html2canvas-ignore="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">
                                <rect x="9" y="9" width="12" height="12" rx="2"></rect>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                            </svg>
                            <span id="label-salin">Salin Kode</span>
                        </button>
                    </div>

                    <div class="bq-receipt__body">
                        <div class="bq-receipt__top">
                            <h2>RINCIAN BOOKING</h2>
                            <span class="bq-status {{ $statusKelas }}">{{ $booking->status }}</span>
                        </div>

                        <div class="bq-receipt__rows">
                            <div class="bq-receipt__row">
                                <span>Nama Pelanggan</span>
                                <strong>{{ $booking->pelanggan->nama }}</strong>
                            </div>
                            <div class="bq-receipt__row">
                                <span>Nomor WhatsApp</span>
                                <strong>{{ $booking->pelanggan->no_hp }}</strong>
                            </div>
                            <div class="bq-receipt__row">
                                <span>Layanan</span>
                                <strong>{{ $booking->layananHarga->nama_layanan }}
                                    ({{ $booking->layananHarga->durasi }} Jam)</strong>
                            </div>
                            <div class="bq-receipt__row">
                                <span>Capster</span>
                                <strong>{{ $booking->jadwalCapster->capster->nama }}</strong>
                            </div>
                            <div class="bq-receipt__row">
                                <span>Tanggal</span>
                                <strong>{{ $tanggalPanjang }}</strong>
                            </div>
                            <div class="bq-receipt__row">
                                <span>Jam</span>
                                <strong>{{ $rentangJam }} WIB</strong>
                            </div>
                        </div>

                        <div class="bq-receipt__total">
                            <span>Total Tagihan</span>
                            <strong>Rp {{ number_format($booking->layananHarga->harga, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="bq-receipt__actions" data-html2canvas-ignore="true">
                        <p class="bq-receipt__actions-title">Langkah selanjutnya</p>

                        <a class="bq-btn bq-btn--green bq-btn--block" href="{{ $waUrl }}" target="_blank"
                            rel="noopener noreferrer">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.98 3.8 13.46 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM16.56 14.41C16.31 14.29 15.09 13.69 14.87 13.6C14.64 13.52 14.48 13.48 14.31 13.73C14.15 13.98 13.67 14.53 13.53 14.69C13.38 14.86 13.24 14.88 12.99 14.76C12.74 14.63 11.94 14.37 11 13.53C10.26 12.87 9.77 12.06 9.62 11.81C9.48 11.56 9.61 11.43 9.73 11.3C9.84 11.19 9.98 11.01 10.1 10.87C10.23 10.72 10.27 10.62 10.35 10.45C10.43 10.28 10.39 10.14 10.33 10.02C10.27 9.89 9.77 8.67 9.57 8.17C9.37 7.69 9.16 7.75 9.01 7.75H8.53C8.37 7.75 8.1 7.81 7.87 8.06C7.64 8.31 7.01 8.91 7.01 10.12C7.01 11.34 7.89 12.52 8.02 12.69C8.14 12.86 9.76 15.35 12.24 16.42C12.83 16.67 13.29 16.83 13.65 16.94C14.24 17.13 14.78 17.1 15.2 17.04C15.67 16.97 16.66 16.44 16.87 15.86C17.07 15.29 17.07 14.79 17.01 14.69C16.95 14.59 16.79 14.53 16.56 14.41Z">
                                </path>
                            </svg>
                            <span>Kirim &amp; Setujui Bill via WhatsApp</span>
                        </a>

                        <div class="bq-receipt__actions-row">
                            <button type="button" class="bq-btn bq-btn--outline bq-btn--block" id="btn-simpan-png">
                                <span id="label-downlobq-png">Simpan Struk (PNG)</span>
                            </button>

                            <a class="bq-btn bq-btn--outline bq-btn--block"
                                href="{{ route('booking.cek', ['kode' => $booking->kode_booking, 'no_hp' => $booking->pelanggan->no_hp]) }}">
                                Cek Status / Batalkan
                            </a>
                        </div>

                        <a class="bq-btn bq-btn--dark bq-btn--block" href="{{ route('booking.index') }}">
                            Kembali ke Halaman Utama
                        </a>

                        <p class="bq-receipt__actions-note">
                            Pembatalan mandiri dapat dilakukan maksimal 30 menit sebelum jam cukur melalui
                            halaman Cek Booking.
                        </p>
                    </div>
                </div>

                <p class="bq-bill__footnote">
                    Simpan tangkapan layar halaman ini sebagai bukti booking yang sah.
                </p>
            </div>
        </div>
    </main>

    @include('pelanggan.partials.footer')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        (function () {
            'use strict';

            var kode = @json($booking->kode_booking);
            var noHp = @json($booking->pelanggan->no_hp);

            // Simpan booking aktif di browser untuk deteksi otomatis
            try {
                localStorage.setItem('barberq_active_booking', JSON.stringify({ kode: kode, no_hp: noHp }));
            } catch (error) {
                // localStorage bisa diblokir di mode privat
            }

            // Salin kode booking
            document.getElementById('btn-salin-kode').addEventListener('click', function () {
                var label = document.getElementById('label-salin');
                var selesai = function () {
                    label.textContent = 'Tersalin!';
                    window.bqToast('Kode booking disalin.');
                    window.setTimeout(function () {
                        label.textContent = 'Salin Kode';
                    }, 1800);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(kode).then(selesai).catch(function () {
                        window.bqToast('Gagal menyalin. Salin manual: ' + kode);
                    });
                } else {
                    window.prompt('Salin kode booking:', kode);
                }
            });

            // Simpan struk sebagai PNG
            var btnPng = document.getElementById('btn-simpan-png');
            var labelPng = document.getElementById('label-downlobq-png');

            btnPng.addEventListener('click', async function () {
                if (typeof window.html2canvas !== 'function') {
                    window.bqToast('Pembuat gambar belum siap. Coba lagi sebentar.');
                    return;
                }

                btnPng.disabled = true;
                labelPng.textContent = 'Membuat gambar…';

                try {
                    if (document.fonts && document.fonts.ready) {
                        await document.fonts.ready;
                    }

                    var canvas = await window.html2canvas(document.getElementById('receipt-card'), {
                        scale: 2,
                        backgroundColor: '#F9FAFB',
                        useCORS: true,
                        logging: false
                    });

                    var link = document.createElement('a');
                    link.download = 'Bill-' + kode + '.png';
                    link.href = canvas.toDataURL('image/png');
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    labelPng.textContent = 'Struk tersimpan!';
                } catch (error) {
                    window.bqToast('Gagal menyimpan struk. Silakan screenshot halaman ini.');
                    labelPng.textContent = 'Simpan Struk (PNG)';
                } finally {
                    window.setTimeout(function () {
                        btnPng.disabled = false;
                        labelPng.textContent = 'Simpan Struk (PNG)';
                    }, 2200);
                }
            });
        })();
    </script>
@endpush
