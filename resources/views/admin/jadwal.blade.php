@extends('layouts.admin')

@section('title', "Jadwal Capster — Barber'Q")
@section('page-title', 'Jadwal & Cuti Capster')
@section('page-subtitle', 'Atur jadwal cuti dan libur capster beserta kuota cuti tahunan.')

@section('content')
    @include('admin.partials.alerts')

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
                            <th class="ps-4">Tanggal</th>
                            <th>Capster</th>
                            <th>Status Hari Itu</th>
                            <th>Keterangan</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-jadwal">
                        @forelse ($jadwals as $j)
                            @php
                                $ketJadwal = (string) ($j->keterangan ?? '');
                                $jenisJadwal = \Illuminate\Support\Str::startsWith($ketJadwal, 'Sakit')
                                    ? 'Sakit'
                                    : (\Illuminate\Support\Str::startsWith($ketJadwal, 'Libur')
                                        ? 'Libur'
                                        : 'Cuti');
                                $statusLabel = $jenisJadwal === 'Sakit' ? 'Sakit' : 'Cuti / Libur';
                                $jenisPill = $jenisJadwal === 'Sakit' ? 'bq-pill--amber' : 'bq-pill--red';
                            @endphp
                            <tr>
                                <td class="ps-4 text-nowrap">
                                    <span class="bq-cutitable__date">{{ $j->tanggal }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="bq-avatar">{{ \Illuminate\Support\Str::of($j->capster->nama)->explode(' ')->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
                                        <span class="bq-cutitable__name">{{ $j->capster->nama }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="bq-pill {{ $jenisPill }}">{{ $statusLabel }}</span>
                                </td>
                                <td>
                                    <div class="bq-cutitable__note">{{ $ketJadwal !== '' ? $ketJadwal : '-' }}</div>
                                </td>
                                <td class="pe-4 text-end">
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id) }}"
                                        onsubmit="return confirm('Batalkan jadwal cuti tanggal {{ $j->tanggal }} untuk {{ $j->capster->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bq-cutitable__cancel">
                                            Batalkan Cuti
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
