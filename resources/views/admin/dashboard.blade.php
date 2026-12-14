@extends('layouts.admin')

@section('title', "Dashboard Admin — Barber'Q")
@section('page-title', 'Kelola Pesanan')
@section('page-subtitle', 'Kelola antrean booking harian, konfirmasi, dan status pesanan pelanggan.')

@section('content')
    @include('admin.partials.alerts')

    <!-- RINGKASAN STATISTIK BOOKING -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">
                Statistik &amp; Laporan Booking
                <span class="badge bg-dark ms-1">
                    {{ $bulanFilter ? \Carbon\Carbon::parse($bulanFilter . '-01')->translatedFormat('F Y') : 'Semua Bulan' }}
                </span>
            </span>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <label class="small text-muted mb-0">Periode:</label>
                <select name="bulan" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">-- Semua Bulan --</option>
                    @foreach ($daftarBulan as $bln)
                        <option value="{{ $bln }}" {{ $bulanFilter === $bln ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($bln . '-01')->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="card-body">
            <div class="row g-3" id="box-statistik">
                <div class="col-6 col-xl-3">
                    <div class="bq-stat">
                        <span class="bq-stat__label">Total Pendapatan (Selesai)</span>
                        <span class="bq-stat__value">
                            Rp {{ number_format($statistik['total_pendapatan'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="bq-stat bq-stat--blue">
                        <span class="bq-stat__label">Transaksi Selesai / Batal</span>
                        <span class="bq-stat__value">
                            <span style="color: var(--bq-blue-dark);">{{ $statistik['total_selesai'] }}</span>
                            <span class="bq-stat__slash">/</span>
                            <span style="color: var(--bq-red);">{{ $statistik['total_dibatalkan'] }}</span>
                        </span>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="bq-stat bq-stat--ink">
                        <span class="bq-stat__label">Layanan Terlaris</span>
                        <span class="bq-stat__value bq-stat__value--text" title="{{ $statistik['layanan_terlaris'] }}">
                            {{ $statistik['layanan_terlaris'] }}
                        </span>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="bq-stat bq-stat--amber">
                        <span class="bq-stat__label">Capster Terfavorit</span>
                        <span class="bq-stat__value bq-stat__value--text">
                            {{ $statistik['capster_terfavorit'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR PESANAN BOOKING (KLIK BARIS UNTUK DROPDOWN DETAIL & AKSI) -->
    <div class="card bq-card--orders mb-4">
        <div class="card-header">
            <div>
                <span class="fw-bold">Daftar Pesanan Masuk (Antrian Aktif)</span>
                <small class="bq-card__hint">
                    Klik baris pesanan untuk membuka rincian &amp; melakukan aksi
                </small>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2">
                @if (request('bulan'))
                    <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                @endif
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    @foreach (['Menunggu Konfirmasi', 'Terkonfirmasi'] as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="bq-book-legend" aria-label="Keterangan warna baris pesanan">
            <span><i class="is-now"></i> Sedang berjalan / sudah masuk jam</span>
            <span><i class="is-over"></i> Lewat jam jadwal</span>
            <span><i class="is-wait"></i> Masih antrian</span>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Capster</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-pesanan">
                    @forelse ($bookings as $b)
                        @php
                            $start = (int) explode(':', $b->slot_jam)[0];
                            $end = $start + (int) $b->layananHarga->durasi;
                            $rentangJam = sprintf('%02d:00 - %02d:00', $start, $end);
                            $waPelanggan = preg_replace(
                                '/^0/',
                                '62',
                                preg_replace('/[^0-9]/', '', $b->pelanggan->no_hp),
                            );

                            $jamMulai = \Carbon\Carbon::parse($b->slot_jam);
                            $jamHadir = $jamMulai->copy()->subMinutes(30)->format('H:i');
                            $tglFmt = \Carbon\Carbon::parse($b->jadwalCapster->tanggal)->format('d-m-Y');
                            $tglTabel = \Carbon\Carbon::parse($b->jadwalCapster->tanggal)->format('Y-m-d');
                            $waktuPesanFmt = $b->waktu_pesan
                                ? \Carbon\Carbon::parse($b->waktu_pesan)->format('d-m-Y H:i') . ' WIB'
                                : '-';

                            $waktuMulai = \Carbon\Carbon::parse($b->jadwalCapster->tanggal . ' ' . $b->slot_jam);
                            $waktuSelesai = $waktuMulai->copy()->addHours((int) $b->layananHarga->durasi);
                            $isLewatSelesai = now()->greaterThanOrEqualTo($waktuSelesai);
                            $sudahWaktunya = now()->greaterThanOrEqualTo($waktuMulai);

                            $rowStateClass = $isLewatSelesai
                                ? 'bq-row--over'
                                : ($sudahWaktunya
                                    ? 'bq-row--now'
                                    : 'bq-row--wait');

                            if ($isLewatSelesai && in_array($b->status, ['Menunggu Konfirmasi', 'Terkonfirmasi'])) {
                                $statusLabel = 'Belum Diselesaikan';
                                $badgeClass = 'bq-pill--red';
                            } elseif ($sudahWaktunya && $b->status === 'Terkonfirmasi') {
                                $statusLabel = 'Sedang Berjalan';
                                $badgeClass = 'bq-pill--green';
                            } else {
                                $statusLabel = $b->status;
                                $badgeClass = match ($b->status) {
                                    'Menunggu Konfirmasi' => 'bq-pill--amber',
                                    'Terkonfirmasi' => 'bq-pill--blue',
                                    'Selesai' => 'bq-pill--green',
                                    default => 'bq-pill--red',
                                };
                            }

                            $pesanWa =
                                "Halo *{$b->pelanggan->nama}*!\n\n" .
                                "Pesanan potong rambut Anda di *Barber'Q* telah *TERKONFIRMASI*.\n\n" .
                                "- *Kode Booking:* {$b->kode_booking}\n" .
                                "- *Layanan:* {$b->layananHarga->nama_layanan}\n" .
                                "- *Capster:* {$b->jadwalCapster->capster->nama}\n" .
                                "- *Tanggal:* {$tglFmt}\n" .
                                "- *Jadwal Cukur:* Pukul {$jamMulai->format('H:i')} WIB\n\n" .
                                "*PENGINGAT PENTING:*\n" .
                                "Mohon hadir *30 menit sebelum waktu pencukuran* (maksimal pukul *{$jamHadir} WIB*) untuk persiapan dan menghindari keterlambatan antrean.\n\n" .
                                "Terima kasih, sampai jumpa di Barber'Q!";

                            $waChatUrl = "https://wa.me/{$waPelanggan}";
                            $waKonfirmasiUrl = "https://wa.me/{$waPelanggan}?text=" . urlencode($pesanWa);

                            $aksiPayload = [
                                'id' => $b->id,
                                'kode' => $b->kode_booking,
                                'nama' => $b->pelanggan->nama,
                                'no_hp' => $b->pelanggan->no_hp,
                                'layanan_id' => $b->layanan_harga_id,
                                'layanan_nama' => $b->layananHarga->nama_layanan,
                                'durasi' => $b->layananHarga->durasi . ' Jam',
                                'capster_id' => $b->jadwalCapster->capster_id,
                                'capster_nama' => $b->jadwalCapster->capster->nama,
                                'tanggal_raw' => $b->jadwalCapster->tanggal,
                                'rentang_jam' => $rentangJam . ' WIB',
                                'status_url' => route('admin.booking.status', $b->id),
                                'reschedule_url' => route('admin.booking.reschedule', $b->id),
                            ];
                        @endphp
                        <tr class="row-clickable {{ $rowStateClass }}" data-booking-id="{{ $b->id }}"
                            onclick="toggleDropdownPesanan({{ $b->id }}, this)">
                            <td class="fw-bold text-nowrap">
                                <span class="chevron-icon text-muted me-1">▼</span>
                                {{ $b->kode_booking }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $b->pelanggan->nama }}</div>
                                <small class="text-muted">{{ $b->pelanggan->no_hp }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $b->layananHarga->nama_layanan }}</div>
                                <small class="text-muted">
                                    Rp {{ number_format($b->layananHarga->harga, 0, ',', '.') }}
                                    ({{ $b->layananHarga->durasi }} Jam)
                                </small>
                            </td>
                            <td class="text-nowrap">{{ $b->jadwalCapster->capster->nama }}</td>
                            <td class="text-nowrap">
                                <div>{{ $tglTabel }}</div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <span class="bq-timepill">{{ $rentangJam }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="bq-pill {{ $badgeClass }}">{{ $statusLabel }}</span>
                            </td>
                        </tr>

                        <!-- BARIS DROPDOWN DETAIL & AKSI PESANAN -->
                        <tr id="dropdown-pesanan-{{ $b->id }}" class="d-none bq-detail-row">
                            <td colspan="6" class="p-0">
                                <div class="bq-order-detail">
                                    <div class="row g-3 align-items-center mb-3">
                                        <div class="col-md-4">
                                            <div class="bq-detail__label">Pelanggan &amp; Kontak</div>
                                            <div class="fw-bold">{{ $b->pelanggan->nama }}</div>
                                            <div class="small">
                                                {{ $b->pelanggan->no_hp }}
                                                <a href="{{ $waChatUrl }}" target="_blank"
                                                    class="badge bg-success text-decoration-none ms-1">Chat WA</a>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="bq-detail__label">Paket &amp; Capster</div>
                                            <div class="fw-semibold">
                                                {{ $b->layananHarga->nama_layanan }} — Rp
                                                {{ number_format($b->layananHarga->harga, 0, ',', '.') }}
                                                ({{ $b->layananHarga->durasi }} Jam)
                                            </div>
                                            <div class="small text-muted">
                                                Capster:
                                                <strong class="text-dark">{{ $b->jadwalCapster->capster->nama }}</strong>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="bq-detail__label">Jadwal &amp; Waktu Pesan</div>
                                            <div class="fw-semibold">{{ $tglTabel }} | {{ $rentangJam }} WIB</div>
                                            <div class="small text-muted">Dipesan: {{ $waktuPesanFmt }}</div>
                                        </div>
                                    </div>

                                    @if ($b->status === 'Terkonfirmasi' && !$sudahWaktunya)
                                        <div class="alert alert-light border small py-2 mb-3">
                                            Tombol <strong>Tandai Selesai</strong> baru aktif saat jadwal cukur dimulai
                                            ({{ $tglFmt }} pukul {{ $jamMulai->format('H:i') }} WIB).
                                        </div>
                                    @endif

                                    <div
                                        class="border-top pt-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <span class="small fw-semibold text-muted">Tindakan Admin:</span>
                                        <div class="d-flex flex-wrap gap-2">
                                            @if ($b->status === 'Menunggu Konfirmasi')
                                                <form method="POST" action="{{ route('admin.booking.status', $b->id) }}"
                                                    class="form-acc-ajax" data-booking-id="{{ $b->id }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Terkonfirmasi">
                                                    <button type="submit" class="btn btn-success btn-sm fw-semibold">
                                                        ACC Pesanan
                                                    </button>
                                                </form>
                                            @elseif ($b->status === 'Terkonfirmasi')
                                                <a href="{{ $waKonfirmasiUrl }}" target="_blank"
                                                    class="btn btn-success btn-sm fw-semibold">
                                                    Kirim Konfirmasi WA
                                                </a>
                                                <form method="POST" action="{{ route('admin.booking.status', $b->id) }}"
                                                    class="form-selesai-ajax" data-booking-id="{{ $b->id }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Selesai">
                                                    <button type="submit" class="btn btn-primary btn-sm fw-semibold"
                                                        @disabled(!$sudahWaktunya)>
                                                        Tandai Selesai
                                                    </button>
                                                </form>
                                            @endif

                                            <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                                data-aksi="{{ json_encode($aksiPayload) }}" onclick="bukaModalReschedule(this)">
                                                Pindah Jadwal
                                            </button>

                                            <button type="button" class="btn btn-outline-danger btn-sm fw-semibold"
                                                data-aksi="{{ json_encode($aksiPayload) }}" onclick="bukaModalBatal(this)">
                                                Tolak / Batalkan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted small py-3">
                                Belum ada transaksi booking masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('modals')
    <!-- POP-UP MODAL KONFIRMASI WHATSAPP SETELAH ACC (SELALU RENDER AGAR BISA DIPANGGIL AJAX TANPA RELOAD) -->
    <div class="modal fade bq-modal" id="modalWaKonfirmasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bq-modal__head bq-modal__hebq--green">
                    <h6 class="modal-title fw-bold mb-0">Pesanan Di-ACC — Kirim Konfirmasi WA</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">
                        Booking <strong id="wa-modal-kode">{{ session('wa_modal.kode') }}</strong> atas nama
                        <strong id="wa-modal-nama">{{ session('wa_modal.nama') }}</strong>
                        (<span id="wa-modal-hp">{{ session('wa_modal.no_hp') }}</span>) telah terkonfirmasi.
                    </p>
                    <div class="alert alert-warning small mb-3">
                        Pesan konfirmasi otomatis telah disiapkan beserta pengingat agar pelanggan hadir
                        <strong>30 menit sebelum jadwal</strong> (pukul
                        <strong id="wa-modal-jam-hadir">{{ session('wa_modal.jam_hadir') ? session('wa_modal.jam_hadir') . ' WIB' : '' }}</strong>
                        untuk jadwal cukur <span id="wa-modal-jam-cukur">{{ session('wa_modal.jam_cukur') }}</span> WIB).
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                        <a href="{{ session('wa_modal.url', '#') }}" id="wa-modal-url" target="_blank"
                            class="btn btn-success fw-semibold"
                            onclick="bootstrap.Modal.getInstance(document.getElementById('modalWaKonfirmasi'))?.hide()">
                            Kirim Pesan WA Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- POP-UP MODAL KONFIRMASI TOLAK / BATALKAN PESANAN -->
    <div class="modal fade bq-modal" id="modalKonfirmasiBatal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bq-modal__head bq-modal__hebq--red">
                    <h6 class="modal-title fw-bold mb-0">Konfirmasi Tolak / Batalkan Pesanan</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="form-konfirmasi-batal" action="">
                    @csrf
                    <input type="hidden" name="status" value="Dibatalkan">
                    <input type="hidden" id="batal-booking-id">
                    <div class="modal-body p-4">
                        <p class="small text-muted mb-3">
                            Apakah Anda yakin ingin menolak/membatalkan pesanan berikut? Slot jam akan otomatis dibuka
                            kembali untuk pelanggan lain.
                        </p>

                        <table class="table table-sm table-bordered small mb-3">
                            <tr>
                                <th class="bg-light" style="width: 35%;">Kode Booking</th>
                                <td id="batal-kode" class="fw-bold"></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Pelanggan</th>
                                <td id="batal-nama"></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Layanan</th>
                                <td id="batal-layanan"></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Jadwal</th>
                                <td id="batal-jadwal"></td>
                            </tr>
                        </table>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Alasan Tolak / Pembatalan <span class="text-danger">*</span>
                            </label>
                            <select id="batal-alasan-select" class="form-select form-select-sm"
                                onchange="aturAlasanBatalAdmin()">
                                <option value="Pelanggan tidak merespons konfirmasi WA">
                                    Pelanggan tidak merespons konfirmasi WA
                                </option>
                                <option value="Permintaan pembatalan dari pelanggan via WA">
                                    Permintaan pembatalan dari pelanggan via WA
                                </option>
                                <option value="Pelanggan terlambat hadir melewati batas toleransi">
                                    Pelanggan terlambat hadir melewati batas toleransi
                                </option>
                                <option value="Kendala operasional / capster berhalangan mendadak">
                                    Kendala operasional / capster berhalangan mendadak
                                </option>
                                <option value="LAINNYA">Lainnya (Tulis keterangan manual)...</option>
                            </select>
                            <input type="text" name="keterangan_batal" id="batal-keterangan-input"
                                class="form-control form-control-sm mt-2 d-none"
                                value="Pelanggan tidak merespons konfirmasi WA" placeholder="Tulis alasan pembatalan..."
                                required>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                Kembali
                            </button>
                            <button type="submit" class="btn btn-danger btn-sm fw-semibold" id="btn-submit-batal">
                                Ya, Tolak / Batalkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- POP-UP MODAL RESCHEDULE / PINDAH JADWAL -->
    <div class="modal fade bq-modal" id="modalRescheduleBooking" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bq-modal__head">
                    <h6 class="modal-title fw-bold mb-0">Pindah Jadwal / Capster (Reschedule)</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="form-reschedule-booking" action="">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="bg-light border rounded p-2 px-3 small mb-3">
                            <div>
                                <strong>Kode:</strong> <span id="resc-kode"></span> — <span id="resc-nama"></span>
                            </div>
                            <div><strong>Layanan:</strong> <span id="resc-layanan"></span></div>
                            <div class="text-muted">
                                <strong>Jadwal Saat Ini:</strong> <span id="resc-lama"></span>
                            </div>
                        </div>

                        <input type="hidden" id="resc-booking-id">
                        <input type="hidden" id="resc-layanan-id">
                        <input type="hidden" name="slot_jam" id="resc-slot-jam" required>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Capster Baru</label>
                                <select name="capster_id" id="resc-capster-id" class="form-select form-select-sm" required>
                                    @foreach ($capsters->where('status', 'Aktif') as $c)
                                        <option value="{{ $c->id }}">{{ $c->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Tanggal Baru</label>
                                <input type="date" name="tanggal" id="resc-tanggal" class="form-control form-control-sm"
                                    min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+14 days')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Pilih Slot Jam Tersedia</label>
                            <div id="resc-slot-container" class="d-flex flex-wrap gap-2 p-2 bg-light border rounded">
                                <span class="text-muted small">Memuat slot jam...</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-dark btn-sm fw-semibold" id="btn-submit-resc" disabled>
                                Simpan Jadwal Baru
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    @if (session('wa_modal'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalWa = new bootstrap.Modal(document.getElementById('modalWaKonfirmasi'));
                modalWa.show();
            });
        </script>
    @elseif (session('wa_konfirmasi_url'))
        <script>
            window.open(@json(session('wa_konfirmasi_url')), '_blank');
        </script>
    @endif

    <script>
        const openDropdownIds = new Set(
            JSON.parse(sessionStorage.getItem('barberq_open_dropdowns') || '[]')
        );

        function simpanStateDropdown() {
            sessionStorage.setItem(
                'barberq_open_dropdowns',
                JSON.stringify(Array.from(openDropdownIds))
            );
        }

        // Pulihkan dropdown yang terbuka setelah halaman reload
        document.addEventListener('DOMContentLoaded', function () {
            openDropdownIds.forEach(id => {
                const rowEl = document.querySelector(`#tbody-pesanan tr[data-booking-id="${id}"]`);
                const detailRow = document.getElementById(`dropdown-pesanan-${id}`);
                if (rowEl && detailRow) {
                    rowEl.classList.add('row-expanded');
                    detailRow.classList.remove('d-none');
                }
            });
        });

        // --- HELPER: SYNC TABEL PESANAN & STATISTIK TANPA REFRESH HALAMAN ---
        let kodePesananTerakhir = new Set(
            Array.from(document.querySelectorAll('#tbody-pesanan tr[data-booking-id] td:first-child'))
                .map(td => td.textContent.replace('▼', '').trim())
                .filter(kode => kode.startsWith('BQ-'))
        );

        function bunyiNotifPesananBaru() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.35);
            } catch (e) { }
        }

        async function syncDashboardData(cekNotif = false) {
            try {
                const urlObj = new URL(window.location.href);
                urlObj.searchParams.set('_rt', Date.now());

                const res = await fetch(urlObj.toString(), {
                    cache: 'no-store',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');

                const kodeBaruList = Array.from(doc.querySelectorAll('#tbody-pesanan tr[data-booking-id] td:first-child'))
                    .map(td => td.textContent.replace('▼', '').trim())
                    .filter(kode => kode.startsWith('BQ-'));

                if (cekNotif) {
                    const adaPesananBaru = kodeBaruList.some(kode => !kodePesananTerakhir.has(kode));
                    if (adaPesananBaru) {
                        bunyiNotifPesananBaru();
                        document.title = '(Pesanan Baru!) Dashboard Admin - Barber\'Q';
                        setTimeout(() => {
                            document.title = 'Dashboard Admin - Barber\'Q';
                        }, 5000);
                    }
                }
                kodePesananTerakhir = new Set(kodeBaruList);

                openDropdownIds.forEach(id => {
                    const rowBaru = doc.querySelector(`#tbody-pesanan tr[data-booking-id="${id}"]`);
                    const detailBaru = doc.getElementById(`dropdown-pesanan-${id}`);
                    if (rowBaru && detailBaru) {
                        rowBaru.classList.add('row-expanded');
                        detailBaru.classList.remove('d-none');
                    }
                });

                ['tbody-pesanan', 'box-statistik'].forEach(id => {
                    const elBaru = doc.getElementById(id);
                    const elLama = document.getElementById(id);
                    if (elBaru && elLama && elLama.innerHTML !== elBaru.innerHTML) {
                        elLama.innerHTML = elBaru.innerHTML;
                    }
                });
            } catch (e) {
                console.warn('Sync dashboard tertunda:', e);
            }
        }

        // --- 0. DROPDOWN DETAIL & AKSI ANTRIAN PESANAN ---
        function toggleDropdownPesanan(id, rowEl) {
            const detailRow = document.getElementById(`dropdown-pesanan-${id}`);
            if (!detailRow) return;

            const isHidden = detailRow.classList.contains('d-none');
            if (isHidden) {
                detailRow.classList.remove('d-none');
                rowEl.classList.add('row-expanded');
                openDropdownIds.add(String(id));
            } else {
                detailRow.classList.add('d-none');
                rowEl.classList.remove('row-expanded');
                openDropdownIds.delete(String(id));
            }
            simpanStateDropdown();
        }

        function bukaModalReschedule(btn) {
            const data = JSON.parse(btn.dataset.aksi);

            document.getElementById('form-reschedule-booking').action = data.reschedule_url;
            document.getElementById('resc-booking-id').value = data.id;
            document.getElementById('resc-kode').textContent = data.kode;
            document.getElementById('resc-nama').textContent = `${data.nama} (${data.no_hp})`;
            document.getElementById('resc-layanan').textContent = `${data.layanan_nama} (${data.durasi})`;
            document.getElementById('resc-lama').textContent =
                `${data.capster_nama} | ${data.tanggal_raw} (${data.rentang_jam})`;
            document.getElementById('resc-layanan-id').value = data.layanan_id;
            document.getElementById('resc-capster-id').value = data.capster_id;

            const today = "{{ date('Y-m-d') }}";
            document.getElementById('resc-tanggal').value = data.tanggal_raw >= today ? data.tanggal_raw : today;

            const btnSubmit = document.getElementById('btn-submit-resc');
            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Simpan Jadwal Baru';

            loadSlotReschedule();
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRescheduleBooking')).show();
        }

        function aturAlasanBatalAdmin() {
            const sel = document.getElementById('batal-alasan-select');
            const inp = document.getElementById('batal-keterangan-input');
            if (sel.value === 'LAINNYA') {
                inp.classList.remove('d-none');
                inp.value = '';
                inp.focus();
            } else {
                inp.classList.add('d-none');
                inp.value = sel.value;
            }
        }

        function bukaModalBatal(btn) {
            const data = JSON.parse(btn.dataset.aksi);

            document.getElementById('form-konfirmasi-batal').action = data.status_url;
            document.getElementById('batal-booking-id').value = data.id;
            document.getElementById('batal-kode').textContent = data.kode;
            document.getElementById('batal-nama').textContent = `${data.nama} (${data.no_hp})`;
            document.getElementById('batal-layanan').textContent = data.layanan_nama;
            document.getElementById('batal-jadwal').textContent = `${data.tanggal_raw} (${data.rentang_jam})`;

            document.getElementById('batal-alasan-select').selectedIndex = 0;
            aturAlasanBatalAdmin();

            const btnSubmit = document.getElementById('btn-submit-batal');
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Ya, Tolak / Batalkan';

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKonfirmasiBatal')).show();
        }

        // --- SUBMIT TOLAK / BATALKAN TANPA REFRESH ---
        const formBatal = document.getElementById('form-konfirmasi-batal');
        if (formBatal) {
            formBatal.addEventListener('submit', async function (e) {
                e.preventDefault();

                const btnSubmit = document.getElementById('btn-submit-batal');
                const bookingId = document.getElementById('batal-booking-id').value;
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Memproses...';

                try {
                    const token = formBatal.querySelector('input[name="_token"]')?.value ||
                        document.querySelector('meta[name="csrf-token"]')?.content || '';

                    const res = await fetch(formBatal.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: new FormData(formBatal)
                    });

                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                        throw new Error(firstErr || data.message || 'Gagal membatalkan pesanan.');
                    }

                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKonfirmasiBatal')).hide();

                    if (bookingId) {
                        openDropdownIds.delete(String(bookingId));
                        simpanStateDropdown();
                    }

                    await syncDashboardData(false);
                } catch (err) {
                    alert(err.message);
                } finally {
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = 'Ya, Tolak / Batalkan';
                }
            });
        }

        // --- 1. MODAL RESCHEDULE / PINDAH JADWAL ---
        async function loadSlotReschedule() {
            const bookingIdEl = document.getElementById('resc-booking-id');
            const layananEl = document.getElementById('resc-layanan-id');
            const capsterEl = document.getElementById('resc-capster-id');
            const tanggalEl = document.getElementById('resc-tanggal');
            const container = document.getElementById('resc-slot-container');
            const slotInput = document.getElementById('resc-slot-jam');
            const btnSubmit = document.getElementById('btn-submit-resc');

            if (!layananEl || !capsterEl || !tanggalEl) return;

            slotInput.value = '';
            btnSubmit.disabled = true;
            container.innerHTML = '<span class="text-muted small">Memuat ketersediaan slot...</span>';

            try {
                const ignoreParam = bookingIdEl && bookingIdEl.value ? `&ignore_booking_id=${bookingIdEl.value}` : '';
                const url =
                    `{{ route('booking.cekSlot') }}?layanan_id=${layananEl.value}&capster_id=${capsterEl.value}&tanggal=${tanggalEl.value}${ignoreParam}`;
                const res = await fetch(url, {
                    cache: 'no-store'
                });
                const data = await res.json();

                if (data.libur) {
                    container.innerHTML = `<div class="text-danger small fw-semibold">${data.keterangan}</div>`;
                    return;
                }

                container.innerHTML = '';
                data.slots.forEach(slot => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `btn btn-sm ${slot.tersedia ? 'btn-outline-dark' : 'btn-secondary disabled'}`;
                    btn.textContent = slot.label + (slot.tersedia ? '' : (slot.status_label || ' (Penuh)'));
                    btn.disabled = !slot.tersedia;

                    if (slot.tersedia) {
                        btn.addEventListener('click', () => {
                            container.querySelectorAll('button').forEach(b => {
                                b.classList.remove('btn-dark', 'text-white');
                                if (!b.disabled) b.classList.add('btn-outline-dark');
                            });
                            btn.classList.remove('btn-outline-dark');
                            btn.classList.add('btn-dark', 'text-white');
                            slotInput.value = slot.jam;
                            btnSubmit.disabled = false;
                        });
                    }
                    container.appendChild(btn);
                });
            } catch (e) {
                container.innerHTML = '<span class="text-danger small">Gagal memuat slot jam.</span>';
            }
        }

        const rescCapster = document.getElementById('resc-capster-id');
        const rescTanggal = document.getElementById('resc-tanggal');
        const formResc = document.getElementById('form-reschedule-booking');

        if (rescCapster) rescCapster.addEventListener('change', loadSlotReschedule);
        if (rescTanggal) rescTanggal.addEventListener('change', loadSlotReschedule);

        // --- SUBMIT PINDAH JADWAL (RESCHEDULE) TANPA REFRESH ---
        if (formResc) {
            formResc.addEventListener('submit', async function (e) {
                e.preventDefault();

                const btnSubmit = document.getElementById('btn-submit-resc');
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Menyimpan...';

                try {
                    const token = formResc.querySelector('input[name="_token"]')?.value ||
                        document.querySelector('meta[name="csrf-token"]')?.content || '';

                    const res = await fetch(formResc.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: new FormData(formResc)
                    });

                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                        throw new Error(firstErr || data.message || 'Gagal memindahkan jadwal.');
                    }

                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRescheduleBooking')).hide();
                    await syncDashboardData(false);
                } catch (err) {
                    alert(err.message);
                    btnSubmit.disabled = false;
                } finally {
                    btnSubmit.textContent = 'Simpan Jadwal Baru';
                }
            });
        }

        // --- 2. REAL-TIME AUTO-REFRESH (PAUSE SAAT MODAL AKTIF + PERTAHANKAN DROPDOWN TERBUKA) ---
        setInterval(() => {
            if (document.querySelector('.modal.show')) return;
            syncDashboardData(true);
        }, 3000);

        // --- 3. POP-UP WHATSAPP & ACC PESANAN TANPA REFRESH ---
        function tampilkanModalWa(waData) {
            if (!waData) return;

            let modalEl = document.getElementById('modalWaKonfirmasi');
            if (!modalEl) {
                const wrapper = document.createElement('div');
                wrapper.innerHTML = `
                    <div class="modal fade bq-modal" id="modalWaKonfirmasi" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bq-modal__head bq-modal__hebq--green">
                                    <h6 class="modal-title fw-bold mb-0">Pesanan Di-ACC — Kirim Konfirmasi WA</h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="mb-2">
                                        Booking <strong id="wa-modal-kode"></strong> atas nama
                                        <strong id="wa-modal-nama"></strong> (<span id="wa-modal-hp"></span>) telah terkonfirmasi.
                                    </p>
                                    <div class="alert alert-warning small mb-3">
                                        Pesan konfirmasi otomatis telah disiapkan beserta pengingat agar pelanggan hadir
                                        <strong>30 menit sebelum jadwal</strong> (pukul <strong id="wa-modal-jam-hadir"></strong>
                                        untuk jadwal cukur <span id="wa-modal-jam-cukur"></span> WIB).
                                    </div>
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <a href="#" id="wa-modal-url" target="_blank" class="btn btn-success fw-semibold"
                                            onclick="bootstrap.Modal.getInstance(document.getElementById('modalWaKonfirmasi'))?.hide()">
                                            Kirim Pesan WA Sekarang
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.body.appendChild(wrapper.firstElementChild);
                modalEl = document.getElementById('modalWaKonfirmasi');
            }

            const setElText = (id, text) => {
                const el = document.getElementById(id);
                if (el) el.textContent = text ?? '';
            };

            setElText('wa-modal-kode', waData.kode);
            setElText('wa-modal-nama', waData.nama);
            setElText('wa-modal-hp', waData.no_hp);
            setElText('wa-modal-jam-hadir', `${waData.jam_hadir} WIB`);
            setElText('wa-modal-jam-cukur', waData.jam_cukur);

            const urlEl = document.getElementById('wa-modal-url');
            if (urlEl && waData.url) {
                urlEl.href = waData.url;
            }

            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.form-acc-ajax');
            if (!form) return;

            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            const bookingId = form.dataset.bookingId;

            btn.disabled = true;
            btn.innerHTML = 'Memproses...';

            try {
                const token = form.querySelector('input[name="_token"]')?.value ||
                    document.querySelector('meta[name="csrf-token"]')?.content || '';

                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: new FormData(form)
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal mengonfirmasi pesanan.');
                }

                // Sinkronkan baris tabel (badge Terkonfirmasi + tombol Tandai Selesai) tanpa reload
                await syncDashboardData(false);

                // Munculkan pop-up modal WhatsApp tanpa reload
                tampilkanModalWa(data.wa_modal);

            } catch (err) {
                alert(err.message);
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });

        // --- 4. TANDAI SELESAI TANPA REFRESH & POSISI SCROLL TETAP ---
        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.form-selesai-ajax');
            if (!form) return;

            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            const bookingId = form.dataset.bookingId;

            btn.disabled = true;
            btn.innerHTML = 'Menyimpan...';

            try {
                const token = form.querySelector('input[name="_token"]')?.value ||
                    document.querySelector('meta[name="csrf-token"]')?.content || '';

                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: new FormData(form)
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menandai pesanan selesai.');
                }

                openDropdownIds.delete(String(bookingId));
                simpanStateDropdown();

                // Hapus pesanan selesai dari antrian & update statistik pendapatan tanpa reload
                await syncDashboardData(false);

            } catch (err) {
                alert(err.message);
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    </script>
@endpush