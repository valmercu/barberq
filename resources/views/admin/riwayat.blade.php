@extends('layouts.admin')

@section('title', "Riwayat Booking — Barber'Q")
@section('page-title', 'Riwayat Booking')
@section('page-subtitle', 'Rekapitulasi seluruh transaksi selesai, dibatalkan, serta laporan pendapatan per periode.')

@section('content')
    @include('admin.partials.alerts')

    @php
        $totalRiwayat = $riwayatBookings->count();
        $grupStatus = $riwayatBookings->groupBy('status')->map->count();
        $jumlahSelesai = $grupStatus->get('Selesai', 0);
        $jumlahBatal = $grupStatus->get('Dibatalkan', 0);
        $jumlahLewat = $grupStatus->get('Lewat Jadwal', 0);
    @endphp

    <!-- HISTORI TRANSAKSI & PEMBATALAN BOOKING -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="fw-bold">Histori Transaksi &amp; Pembatalan Booking</span>
                <small class="bq-card__hint">
                    {{ $bulanFilter ? \Carbon\Carbon::parse($bulanFilter . '-01')->translatedFormat('F Y') : 'Semua Periode' }}
                    &middot; {{ $totalRiwayat }} transaksi
                </small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="{{ route('admin.riwayat') }}" class="d-flex align-items-center gap-2">
                    <label class="small text-muted mb-0">Periode:</label>
                    <select name="bulan" class="form-select form-select-sm" style="width: auto;"
                        onchange="this.form.submit()">
                        <option value="">-- Semua Bulan --</option>
                        @foreach ($daftarBulan as $bln)
                            <option value="{{ $bln }}" {{ $bulanFilter === $bln ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($bln . '-01')->translatedFormat('F Y') }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <button type="button" class="btn bq-btn-green btn-sm fw-semibold" onclick="exportRiwayatCsv()">
                    Export Laporan
                </button>
            </div>
        </div>

        <div class="bq-table-tools">
            <div class="bq-filter" id="filter-riwayat">
                <button type="button" class="bq-filter__item is-active" data-filter="all">
                    Semua ({{ $totalRiwayat }})
                </button>
                <button type="button" class="bq-filter__item" data-filter="selesai">
                    Selesai ({{ $jumlahSelesai }})
                </button>
                <button type="button" class="bq-filter__item" data-filter="dibatalkan">
                    Dibatalkan ({{ $jumlahBatal }})
                </button>
                <button type="button" class="bq-filter__item" data-filter="lewat-jadwal">
                    Lewat Jadwal ({{ $jumlahLewat }})
                </button>
            </div>
            <span class="bq-table-tools__hint">Klik filter untuk menyaring status akhir</span>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0" id="tabel-riwayat">
                <thead>
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Pelanggan</th>
                        <th>Layanan &amp; Capster</th>
                        <th>Tarif</th>
                        <th class="pe-3 text-wrap">Status &amp; Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tbody-arsip-booking">
                    @forelse ($riwayatBookings as $rb)
                        @php
                            $rbStart = (int) explode(':', $rb->slot_jam)[0];
                            $rbEnd = $rbStart + (int) $rb->layananHarga->durasi;
                            $riwayatPill = match ($rb->status) {
                                'Selesai' => 'bq-pill--green',
                                'Lewat Jadwal' => 'bq-pill--gray',
                                default => 'bq-pill--red',
                            };
                        @endphp
                        <tr data-state="{{ \Illuminate\Support\Str::slug($rb->status) }}">
                            <td class="fw-bold small ps-3 text-nowrap">{{ $rb->kode_booking }}</td>
                            <td class="small">
                                <span class="d-block fw-semibold">{{ $rb->jadwalCapster->tanggal }}</span>
                                <span class="text-muted">{{ sprintf('%02d:00 - %02d:00', $rbStart, $rbEnd) }}</span>
                            </td>
                            <td class="small">
                                <span class="d-block fw-semibold">{{ $rb->pelanggan->nama }}</span>
                                <span class="text-muted">{{ $rb->pelanggan->no_hp }}</span>
                            </td>
                            <td class="small">
                                <span class="d-block fw-semibold">{{ $rb->layananHarga->nama_layanan }}</span>
                                <span class="text-muted">{{ $rb->jadwalCapster->capster->nama }}</span>
                            </td>
                            <td class="small text-nowrap">
                                @if ($rb->status === 'Selesai')
                                    <span class="bq-price text-success">
                                        Rp {{ number_format($rb->layananHarga->harga, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="bq-price text-muted text-decoration-line-through">
                                        Rp {{ number_format($rb->layananHarga->harga, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>
                            <td class="pe-3">
                                <span class="bq-pill {{ $riwayatPill }}">{{ $rb->status }}</span>
                                <span class="bq-row-note"
                                    title="{{ $rb->keterangan_batal ?? ($rb->status === 'Selesai' ? 'Layanan selesai' : '-') }}">
                                    {{ $rb->keterangan_batal ?? ($rb->status === 'Selesai' ? 'Layanan selesai' : '-') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted small py-4">
                                Belum ada riwayat booking pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Filter status riwayat (client-side, tetap aktif setelah auto-refresh)
        let filterRiwayat = 'all';

        function terapkanFilterRiwayat() {
            document.querySelectorAll('#tbody-arsip-booking > tr[data-state]').forEach(tr => {
                tr.classList.toggle('d-none', filterRiwayat !== 'all' && tr.dataset.state !== filterRiwayat);
            });
        }

        document.querySelectorAll('#filter-riwayat [data-filter]').forEach(btn => {
            btn.addEventListener('click', () => {
                filterRiwayat = btn.dataset.filter;
                document.querySelectorAll('#filter-riwayat [data-filter]').forEach(b => {
                    b.classList.toggle('is-active', b === btn);
                });
                terapkanFilterRiwayat();
            });
        });

        // Export laporan riwayat booking ke CSV
        function exportRiwayatCsv() {
            const rows = [];
            const header = ['Kode', 'Tanggal & Jam', 'Pelanggan', 'Layanan & Capster', 'Tarif', 'Status Akhir',
                'Keterangan'
            ];
            rows.push(header);

            document.querySelectorAll('#tbody-arsip-booking tr').forEach(tr => {
                const cells = Array.from(tr.querySelectorAll('td'));
                if (cells.length < 6 || tr.classList.contains('d-none')) return;

                const clean = (value) => String(value).replace(/\s+/g, ' ').trim();
                const status = tr.querySelector('.bq-pill')?.innerText ?? '';
                const note = tr.querySelector('.bq-row-note')?.innerText ?? '';
                const dasar = cells.slice(0, 5).map(td => clean(td.innerText));

                rows.push([...dasar, clean(status), clean(note)]);
            });

            if (rows.length <= 1) {
                alert('Tidak ada data untuk diekspor.');
                return;
            }

            const csv = rows.map(row => row.map(val => `"${String(val).replace(/"/g, '""')}"`).join(';')).join('\n');
            const blob = new Blob(['\ufeff' + csv], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            const periode = "{{ $bulanFilter ?: 'semua' }}";

            link.href = URL.createObjectURL(blob);
            link.download = `riwayat-booking-${periode}.csv`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(link.href);
        }

        // Auto-refresh tabel riwayat
        setInterval(async () => {
            if (document.querySelector('.modal.show')) return;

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
                const elBaru = doc.getElementById('tbody-arsip-booking');
                const elLama = document.getElementById('tbody-arsip-booking');

                if (elBaru && elLama && elLama.innerHTML !== elBaru.innerHTML) {
                    elLama.innerHTML = elBaru.innerHTML;
                    terapkanFilterRiwayat();
                }
            } catch (e) {
                console.warn('Sync riwayat booking tertunda:', e);
            }
        }, 3000);
    </script>
@endpush
