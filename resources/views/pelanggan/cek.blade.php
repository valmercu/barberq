@extends('layouts.pelanggan')

@section('title', "Cek & Batal Booking — Barber'Q")

@section('content')
    @include('pelanggan.partials.simple-nav', ['backUrl' => route('booking.index'), 'backLabel' => 'Beranda'])

    <main class="bq-page bq-check">
        <div class="bq-container">
            <div class="bq-check__head">
                <p class="bq-eyebrow">Kelola Booking</p>
                <h1 class="bq-check__title">Cek &amp; batal booking.</h1>
                <p class="bq-check__desc">
                    Masukkan kode booking dan nomor WhatsApp yang kamu pakai saat memesan untuk melihat detail
                    jadwal potongmu.
                </p>
            </div>

            <div class="bq-search-card">
                <div class="bq-search-grid">
                    <div class="bq-field">
                        <label for="kode_booking">Kode Booking</label>
                        <input type="text" class="bq-input" id="kode_booking" placeholder="Contoh: BQ-A8F21"
                            autocomplete="off" spellcheck="false" style="text-transform: uppercase;">
                    </div>

                    <div class="bq-field">
                        <label for="no_hp">Nomor HP / WhatsApp</label>
                        <input type="tel" class="bq-input" id="no_hp" placeholder="Contoh: 081234567890"
                            inputmode="numeric" maxlength="15"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off">
                    </div>
                </div>

                <button type="button" class="bq-btn bq-btn--dark bq-btn--block" id="btn-cek">
                    Cek Pesanan
                </button>

                <p class="bq-search-note">
                    Kode booking dan nomor HP harus sama dengan data saat pemesanan.
                </p>
            </div>

            <div class="bq-check-alert" id="cek-alert" role="alert" hidden></div>

            <section class="bq-result" id="hasil" hidden aria-live="polite">
                <div class="bq-result__banner" id="hasil-banner">Pesanan ditemukan</div>

                <div class="bq-result__body">
                    <div class="bq-result__top">
                        <div>
                            <p class="bq-result__label">KODE BOOKING</p>
                            <p class="bq-result__code" id="hasil-kode">&mdash;</p>
                        </div>
                        <span class="bq-status bq-status--waiting" id="hasil-status">&mdash;</span>
                    </div>

                    <div class="bq-detail-list">
                        <div class="bq-detail-row">
                            <span>Nama</span>
                            <strong id="hasil-nama">&mdash;</strong>
                        </div>
                        <div class="bq-detail-row">
                            <span>No. WhatsApp</span>
                            <strong id="hasil-hp">&mdash;</strong>
                        </div>
                        <div class="bq-detail-row">
                            <span>Layanan</span>
                            <strong id="hasil-layanan">&mdash;</strong>
                        </div>
                        <div class="bq-detail-row">
                            <span>Capster</span>
                            <strong id="hasil-capster">&mdash;</strong>
                        </div>
                        <div class="bq-detail-row">
                            <span>Tanggal</span>
                            <strong id="hasil-tanggal">&mdash;</strong>
                        </div>
                        <div class="bq-detail-row">
                            <span>Jam</span>
                            <strong id="hasil-jam">&mdash;</strong>
                        </div>
                        <div class="bq-detail-row bq-detail-row--total">
                            <span>Total biaya</span>
                            <strong id="hasil-total">&mdash;</strong>
                        </div>
                    </div>

                    <p class="bq-check-alert" id="hasil-info" hidden style="margin: 14px 0 0;"></p>

                    <div class="bq-result__cancel">
                        <button type="button" class="bq-btn bq-btn--danger-outline bq-btn--block" id="btn-batal">
                            Batalkan Booking
                        </button>
                    </div>
                </div>
            </section>

            <p class="bq-check__new">
                Belum punya booking?
                <a href="{{ route('booking.reservasi') }}">Booking sekarang</a>
            </p>
        </div>
    </main>

    {{-- Dialog pembatalan --}}
    <dialog class="bq-dialog bq-dialog--sm" id="dialog-batal" aria-labelledby="judul-batal">
        <div class="bq-dialog__card">
            <div class="bq-cancel-icon" aria-hidden="true">!</div>

            <h2 class="bq-cancel-title" id="judul-batal">Batalkan booking ini?</h2>
            <p class="bq-cancel-copy">
                Slot jam akan dibuka kembali untuk pelanggan lain. Pembatalan mandiri hanya bisa dilakukan
                maksimal <strong>30 menit</strong> sebelum jadwal cukur.
            </p>

            <div class="bq-field" style="margin-bottom: 18px;">
                <label for="alasan-batal">Alasan pembatalan</label>
                <select class="bq-input" id="alasan-batal">
                    <option value="Ada keperluan mendadak">Ada keperluan mendadak</option>
                    <option value="Ingin ganti jadwal / jam cukur">Ingin ganti jadwal / jam cukur</option>
                    <option value="Ingin ganti layanan / capster">Ingin ganti layanan / capster</option>
                    <option value="Salah pilih tanggal atau jam">Salah pilih tanggal atau jam</option>
                    <option value="LAINNYA">Lainnya (tulis alasan)</option>
                </select>
            </div>

            <div class="bq-field" id="field-alasan-lain" hidden style="margin-bottom: 18px;">
                <label for="alasan-lain">Tulis alasan</label>
                <input type="text" class="bq-input" id="alasan-lain" maxlength="200"
                    placeholder="Contoh: jadwal bentrok dengan acara keluarga">
            </div>

            <div class="bq-cancel-actions">
                <button type="button" class="bq-btn bq-btn--outline" data-bq-close>Simpan Booking</button>
                <button type="button" class="bq-btn bq-btn--danger" id="btn-konfirmasi-batal">
                    Ya, Batalkan
                </button>
            </div>
        </div>
    </dialog>

    @include('pelanggan.partials.footer')
@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            var cekUrl = @json(route('booking.cekPesanan'));
            var batalUrl = @json(route('booking.batal'));
            var csrfToken = @json(csrf_token());

            var kodeInput = document.getElementById('kode_booking');
            var hpInput = document.getElementById('no_hp');
            var btnCek = document.getElementById('btn-cek');
            var alertBox = document.getElementById('cek-alert');
            var hasil = document.getElementById('hasil');
            var btnBatal = document.getElementById('btn-batal');
            var dialogBatal = document.getElementById('dialog-batal');
            var alasanSelect = document.getElementById('alasan-batal');
            var alasanLainField = document.getElementById('field-alasan-lain');
            var alasanLain = document.getElementById('alasan-lain');
            var btnKonfirmasiBatal = document.getElementById('btn-konfirmasi-batal');

            var aktif = { kode: '', no_hp: '', bisa_batal: false };

            var tanggalPanjang = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            function formatTanggal(value) {
                if (!value) {
                    return '—';
                }
                var parts = String(value).split(' ')[0].split('-');
                if (parts.length !== 3) {
                    return value;
                }
                var date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
                return tanggalPanjang.format(date);
            }

            function statusKelas(status) {
                if (status === 'Terkonfirmasi') {
                    return 'bq-status--active';
                }
                if (status === 'Menunggu Konfirmasi') {
                    return 'bq-status--waiting';
                }
                if (status === 'Selesai') {
                    return 'bq-status--done';
                }
                return 'bq-status--cancel';
            }

            function tampilkanAlert(pesan) {
                alertBox.textContent = pesan;
                alertBox.hidden = false;
            }

            function sembunyikanAlert() {
                alertBox.hidden = true;
                alertBox.textContent = '';
            }

            function isiHasil(json) {
                var d = json.data;

                document.getElementById('hasil-kode').textContent = d.kode_booking;
                document.getElementById('hasil-nama').textContent = d.nama;
                document.getElementById('hasil-hp').textContent = d.no_hp;
                document.getElementById('hasil-layanan').textContent = d.layanan;
                document.getElementById('hasil-capster').textContent = d.capster;
                document.getElementById('hasil-tanggal').textContent = formatTanggal(d.tanggal);
                document.getElementById('hasil-jam').textContent = d.jam + ' WIB';
                document.getElementById('hasil-total').textContent = d.harga;

                var status = document.getElementById('hasil-status');
                status.textContent = d.status;
                status.className = 'bq-status ' + statusKelas(d.status);

                var banner = document.getElementById('hasil-banner');
                var info = document.getElementById('hasil-info');

                aktif = { kode: d.kode_booking, no_hp: d.no_hp, bisa_batal: !!json.bisa_batal };

                if (json.bisa_batal) {
                    banner.textContent = 'Pesanan ditemukan — masih bisa dibatalkan mandiri';
                    btnBatal.hidden = false;
                    info.hidden = true;
                } else {
                    banner.textContent = d.status === 'Dibatalkan'
                        ? 'Booking ini sudah dibatalkan'
                        : (d.status === 'Selesai'
                            ? 'Booking ini sudah selesai'
                            : 'Pesanan ditemukan');
                    btnBatal.hidden = true;

                    if (json.info_batal) {
                        info.textContent = json.info_batal;
                        info.hidden = false;
                    } else {
                        info.hidden = true;
                    }
                }

                hasil.hidden = false;
            }

            async function cekPesanan() {
                var kode = kodeInput.value.trim().toUpperCase();
                var hp = hpInput.value.trim();

                if (!kode || !hp) {
                    sembunyikanAlert();
                    tampilkanAlert('Isi kode booking dan nomor HP terlebih dahulu.');
                    return;
                }

                kodeInput.value = kode;
                btnCek.disabled = true;
                btnCek.textContent = 'Mengecek…';
                sembunyikanAlert();

                try {
                    var params = new URLSearchParams({ kode_booking: kode, no_hp: hp });
                    var res = await fetch(cekUrl + '?' + params.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    var json = await res.json();

                    if (!res.ok || !json.found) {
                        hasil.hidden = true;
                        tampilkanAlert(json.message || 'Data booking tidak ditemukan. Pastikan kode dan nomor HP sesuai.');
                        return;
                    }

                    isiHasil(json);
                } catch (error) {
                    hasil.hidden = true;
                    tampilkanAlert('Gagal mengecek pesanan. Periksa koneksi lalu coba lagi.');
                } finally {
                    btnCek.disabled = false;
                    btnCek.textContent = 'Cek Pesanan';
                }
            }

            btnCek.addEventListener('click', cekPesanan);
            kodeInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { cekPesanan(); }
            });
            hpInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { cekPesanan(); }
            });

            // ---- Pembatalan ----
            btnBatal.addEventListener('click', function () {
                alasanSelect.value = 'Ada keperluan mendadak';
                alasanLainField.hidden = true;
                alasanLain.value = '';
                dialogBatal.showModal();
            });

            alasanSelect.addEventListener('change', function () {
                var lain = alasanSelect.value === 'LAINNYA';
                alasanLainField.hidden = !lain;
                if (lain) {
                    alasanLain.focus();
                }
            });

            btnKonfirmasiBatal.addEventListener('click', async function () {
                var alasan = alasanSelect.value === 'LAINNYA'
                    ? alasanLain.value.trim()
                    : alasanSelect.value;

                if (alasanSelect.value === 'LAINNYA' && !alasan) {
                    window.bqToast('Tulis alasan pembatalan terlebih dahulu.');
                    alasanLain.focus();
                    return;
                }

                btnKonfirmasiBatal.disabled = true;
                btnKonfirmasiBatal.textContent = 'Membatalkan…';

                try {
                    var res = await fetch(batalUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            kode_booking: aktif.kode,
                            no_hp: aktif.no_hp,
                            alasan_batal: alasan
                        })
                    });

                    var json = await res.json();

                    if (!res.ok || !json.success) {
                        window.bqToast(json.message || 'Gagal membatalkan booking.');
                        return;
                    }

                    dialogBatal.close();
                    localStorage.removeItem('barberq_active_booking');

                    var status = document.getElementById('hasil-status');
                    status.textContent = 'Dibatalkan';
                    status.className = 'bq-status bq-status--cancel';

                    document.getElementById('hasil-banner').textContent = 'Booking berhasil dibatalkan';
                    document.getElementById('hasil-info').hidden = true;
                    btnBatal.hidden = true;

                    window.bqToast(json.message || 'Booking berhasil dibatalkan.');
                } catch (error) {
                    window.bqToast('Gagal menghubungi server. Coba lagi.');
                } finally {
                    btnKonfirmasiBatal.disabled = false;
                    btnKonfirmasiBatal.textContent = 'Ya, Batalkan';
                }
            });

            // ---- Prefill otomatis dari link, localStorage, atau sesi ----
            var url = new URL(window.location.href);
            var preKode = url.searchParams.get('kode') || url.searchParams.get('kode_booking') || '';
            var preHp = url.searchParams.get('no_hp') || url.searchParams.get('hp') || '';

            if (preKode && preHp) {
                kodeInput.value = preKode.toUpperCase();
                hpInput.value = preHp;
                cekPesanan();
                return;
            }

            try {
                var tersimpan = localStorage.getItem('barberq_active_booking');
                if (tersimpan) {
                    var data = JSON.parse(tersimpan);
                    if (data && data.kode && data.no_hp) {
                        kodeInput.value = data.kode;
                        hpInput.value = data.no_hp;
                        cekPesanan();
                    }
                }
            } catch (error) {
                localStorage.removeItem('barberq_active_booking');
            }
        })();
    </script>
@endpush
