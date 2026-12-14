@extends('layouts.admin')

@section('title', "Jadwal Capster — Barber'Q")
@section('page-title', 'Jadwal & Cuti Capster')
@section('page-subtitle', 'Atur jadwal cuti dan libur capster beserta kuota cuti tahunan.')

@section('content')
    @include('admin.partials.alerts')

    <style>
        /* Kecilkan kolom kiri ~1cm (38px) & rapikan jarak tabel agar tidak scroll horizontal */
        @media (min-width: 992px) {
            .bq-split.bq-split--cuti {
                grid-template-columns: minmax(310px, 345px) minmax(0, 1fr) !important;
                gap: 18px !important;
            }
        }

        .bq-cutitable .table th,
        .bq-cutitable .table td {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        .bq-cutitable .table th:first-child,
        .bq-cutitable .table td:first-child {
            padding-left: 18px !important;
        }

        .bq-cutitable .table th:last-child,
        .bq-cutitable .table td:last-child {
            padding-right: 18px !important;
        }

        .bq-cutitable__cancel {
            white-space: nowrap;
        }
    </style>

    @php
        // Kelompokkan jadwal cuti/libur yang tanggalnya berurutan untuk capster & keterangan yang sama
        $groupedJadwals = [];
        foreach ($jadwals->sortBy(['capster_id', 'tanggal']) as $j) {
            $tglCarbon = \Carbon\Carbon::parse($j->tanggal)->startOfDay();
            $ketClean = trim((string) ($j->keterangan ?? ''));
            $lastIdx = count($groupedJadwals) - 1;

            if (
                $lastIdx >= 0 &&
                $groupedJadwals[$lastIdx]['capster_id'] === $j->capster_id &&
                $groupedJadwals[$lastIdx]['keterangan'] === $ketClean &&
                $groupedJadwals[$lastIdx]['end_carbon']->copy()->addDay()->equalTo($tglCarbon)
            ) {
                $groupedJadwals[$lastIdx]['end_carbon'] = $tglCarbon;
                $groupedJadwals[$lastIdx]['ids'][] = $j->id;
            } else {
                $groupedJadwals[] = [
                    'first_id' => $j->id,
                    'ids' => [$j->id],
                    'capster_id' => $j->capster_id,
                    'capster' => $j->capster,
                    'start_carbon' => $tglCarbon,
                    'end_carbon' => $tglCarbon,
                    'keterangan' => $ketClean,
                ];
            }
        }

        usort($groupedJadwals, fn($a, $b) => $a['start_carbon']->timestamp <=> $b['start_carbon']->timestamp);
    @endphp

    <div class="bq-split bq-split--cuti">
        <!-- PENGATURAN JADWAL CUTI / LIBUR CAPSTER -->
        <div class="card bq-cutiform">
            <div class="bq-cutiform__head">
                <h2 class="bq-cutiform__title">Pengaturan Jadwal Cuti / Libur Capster</h2>
                <span class="bq-cutiform__quota">Kuota Cuti Tahunan: Maks. 12 Hari / Tahun</span>
            </div>
            <div class="bq-cutiform__body">
                <form method="POST" action="{{ route('admin.jadwal.store') }}" class="bq-cutiform__form">
                    @csrf
                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-capster">Capster</label>
                        <select name="capster_id" id="cuti-capster" class="form-select" required>
                            <option value="">-- Pilih Capster --</option>
                            @foreach ($capsters->where('status', 'Aktif') as $c)
                                <option value="{{ $c->id }}">{{ $c->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bq-cutiform__dates">
                        <div class="bq-cutiform__field">
                            <label class="form-label" for="cuti-mulai">Dari Tanggal</label>
                            <input type="date" name="tanggal_mulai" id="cuti-mulai" class="form-control"
                                min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="bq-cutiform__field">
                            <label class="form-label" for="cuti-selesai">Sampai Tanggal</label>
                            <input type="date" name="tanggal_selesai" id="cuti-selesai" class="form-control"
                                min="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-jenis">Jenis Cuti</label>
                        <select name="jenis_cuti" id="cuti-jenis" class="form-select" required>
                            <option value="Cuti Tahunan">Cuti Tahunan</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Libur">Libur</option>
                        </select>
                    </div>

                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-keterangan">Keterangan</label>
                        <input type="text" name="keterangan" id="cuti-keterangan" class="form-control"
                            placeholder="Opsional (misal: Mudik)">
                    </div>

                    <button type="submit" class="btn bq-cutiform__submit">Set Cuti / Libur</button>
                </form>
            </div>
        </div>

        <!-- DAFTAR JADWAL CUTI / LIBUR -->
        <div class="card bq-cutitable">
            <div class="bq-cutitable__cap" aria-hidden="true"></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Capster</th>
                            <th>Status Hari Itu</th>
                            <th>Keterangan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-jadwal">
                        @forelse ($groupedJadwals as $g)
                            @php
                                $jumlahHari = count($g['ids']);
                                $tglAwalFmt = $g['start_carbon']->format('d-m-Y');
                                $tglAkhirFmt = $g['end_carbon']->format('d-m-Y');
                                $ketJadwal = $g['keterangan'];
                                $jenisJadwal = \Illuminate\Support\Str::startsWith($ketJadwal, 'Sakit')
                                    ? 'Sakit'
                                    : (\Illuminate\Support\Str::startsWith($ketJadwal, 'Libur')
                                        ? 'Libur'
                                        : 'Cuti');
                                $statusLabel = $jenisJadwal === 'Sakit' ? 'Sakit' : 'Cuti / Libur';
                                $jenisPill = $jenisJadwal === 'Sakit' ? 'bq-pill--amber' : 'bq-pill--red';
                            @endphp
                            <tr>
                                <td class="text-nowrap">
                                    <span class="bq-cutitable__date d-block">{{ $tglAwalFmt }}</span>
                                    @if ($jumlahHari > 1)
                                        <small class="text-muted">s/d {{ $tglAkhirFmt }} ({{ $jumlahHari }} hari)</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="bq-avatar">{{ \Illuminate\Support\Str::of($j->capster->nama ?? ($g['capster']->nama ?? ''))->explode(' ')->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
                                        <span class="bq-cutitable__name">{{ $g['capster']->nama }}</span>
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <span class="bq-pill {{ $jenisPill }}">{{ $statusLabel }}</span>
                                </td>
                                <td>
                                    <div class="bq-cutitable__note">{{ $ketJadwal !== '' ? $ketJadwal : '-' }}</div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $g['first_id']) }}"
                                        onsubmit="return confirm('Batalkan jadwal cuti tanggal {{ $tglAwalFmt }}{{ $jumlahHari > 1 ? ' s/d ' . $tglAkhirFmt : '' }} untuk {{ $g['capster']->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="ids" value="{{ implode(',', $g['ids']) }}">
                                        <button type="submit" class="bq-cutitable__cancel">
                                            Batalkan Cuti{{ $jumlahHari > 1 ? " ({$jumlahHari} hari)" : '' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted small py-4">
                                    Tidak ada jadwal cuti aktif hari ini maupun mendatang (semua capster buka
                                    09:00–21:00).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Sinkronisasi rentang tanggal cuti
        const cutiMulai = document.getElementById('cuti-mulai');
        const cutiSelesai = document.getElementById('cuti-selesai');
        if (cutiMulai && cutiSelesai) {
            cutiMulai.addEventListener('change', () => {
                cutiSelesai.min = cutiMulai.value;
                if (!cutiSelesai.value || cutiSelesai.value < cutiMulai.value) {
                    cutiSelesai.value = cutiMulai.value;
                }
            });
        }

        // Auto-refresh tabel jadwal cuti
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
                const elBaru = doc.getElementById('tbody-jadwal');
                const elLama = document.getElementById('tbody-jadwal');

                if (elBaru && elLama && elLama.innerHTML !== elBaru.innerHTML) {
                    elLama.innerHTML = elBaru.innerHTML;
                }
            } catch (e) {
                console.warn('Sync jadwal cuti tertunda:', e);
            }
        }, 3000);
    </script>
@endpush