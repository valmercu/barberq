@extends('layouts.admin')

@section('title', "Jadwal Capster — Barber'Q")
@section('page-title', 'Jadwal & Cuti Capster')
@section('page-subtitle', 'Atur jadwal cuti dan libur capster beserta kuota cuti tahunan.')

@section('content')
    @include('admin.partials.alerts')

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        /* Kecilkan kolom kiri ~1cm & rapikan jarak tabel agar tidak scroll horizontal */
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

        /* Custom Dropdown Capster (Scrollable & Anti-Terblokir) */
        .bq-capster-dd {
            position: relative;
            width: 100%;
        }

        .bq-capster-dd__trigger {
            width: 100%;
            min-height: 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 12px;
            background-color: #fbf8f1;
            border: 1.5px solid #dfd3be;
            color: #2b2118;
            font-size: 0.92rem;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        .bq-capster-dd__trigger:hover {
            background-color: #f6f0e4;
        }

        .bq-capster-dd__trigger:focus,
        .bq-capster-dd__trigger[aria-expanded="true"] {
            outline: none;
            border-color: #246c3f;
            box-shadow: 0 0 0 3px rgba(36, 108, 63, 0.14);
        }

        .bq-capster-dd__arrow {
            flex-shrink: 0;
            color: #3f3326;
            transition: transform 0.18s ease;
        }

        .bq-capster-dd__trigger[aria-expanded="true"] .bq-capster-dd__arrow {
            transform: rotate(180deg);
        }

        .bq-capster-dd__menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            max-height: 210px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
            background: #fdfbf7;
            border: 1.5px solid #e2d5c1;
            border-radius: 14px;
            box-shadow: 0 14px 32px rgba(43, 33, 24, 0.18);
            padding: 6px;
            z-index: 1050;
        }

        .bq-capster-dd__menu.is-open {
            display: block;
        }

        .bq-capster-dd__menu::-webkit-scrollbar {
            width: 6px;
        }

        .bq-capster-dd__menu::-webkit-scrollbar-thumb {
            background: #d5c7b2;
            border-radius: 99px;
        }

        .bq-capster-dd__item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #2b2118;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.15s, color 0.15s;
        }

        .bq-capster-dd__item:hover {
            background: #efe5d4;
            color: #2b2118;
        }

        .bq-capster-dd__item.is-selected {
            background: #246c3f;
            color: #ffffff;
        }

        .bq-capster-dd__check {
            display: none;
            font-weight: 800;
        }

        .bq-capster-dd__item.is-selected .bq-capster-dd__check {
            display: inline;
        }

        /* Input Tanggal Tema Barber'Q */
        .bq-date-picker-wrap {
            position: relative;
        }

        .bq-date-picker-wrap input[readonly] {
            background-color: #fbf8f1 !important;
            border: 1.5px solid #dfd3be !important;
            border-radius: 12px !important;
            color: #2b2118 !important;
            font-weight: 600;
            cursor: pointer;
            padding-left: 38px;
            padding-right: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .bq-date-picker-wrap input[readonly]:focus {
            border-color: #246c3f !important;
            box-shadow: 0 0 0 3px rgba(36, 108, 63, 0.14) !important;
        }

        .bq-date-picker-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #3f3326;
            display: inline-flex;
            align-items: center;
        }

        /* Popup Kalender Flatpickr Gaya Barber'Q */
        .flatpickr-calendar {
            background: #fdfbf7 !important;
            border: 1px solid #eadfce !important;
            border-radius: 20px !important;
            box-shadow: 0 14px 34px rgba(43, 33, 24, 0.14) !important;
            padding: 14px !important;
            width: 312px !important;
            font-family: inherit !important;
        }

        .flatpickr-calendar::before,
        .flatpickr-calendar::after {
            display: none !important;
        }

        /* Header Bulan & Panah Kiri-Kanan Presisi Tengah */
        .flatpickr-months {
            position: relative !important;
            z-index: 20 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: #efe5d4 !important;
            border-radius: 14px !important;
            height: 44px !important;
            padding: 0 38px !important;
            margin-bottom: 10px !important;
        }

        .flatpickr-months .flatpickr-month {
            background: transparent !important;
            color: #2b2118 !important;
            height: 44px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            overflow: visible !important;
        }

        .flatpickr-current-month {
            position: static !important;
            width: auto !important;
            height: auto !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 4px !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            color: #2b2118 !important;
        }

        .flatpickr-current-month .flatpickr-monthDropdown-months {
            display: none !important;
        }

        .bq-fp-month-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: transparent;
            border: none;
            border-radius: 8px;
            padding: 4px 8px;
            font-size: 0.98rem;
            font-weight: 700;
            color: #2b2118;
            cursor: pointer;
            transition: background-color 0.15s, color 0.15s;
        }

        .bq-fp-month-btn:hover {
            background: rgba(43, 33, 24, 0.08);
        }

        /* Menu Bulan Portal di Body (Anti-Tertimpa & Anti-Terblokir) */
        .bq-fp-month-portal {
            position: fixed;
            width: 156px;
            max-height: 230px;
            overflow-y: auto;
            background: #fdfbf7;
            border: 1.5px solid #e2d5c1;
            border-radius: 14px;
            box-shadow: 0 14px 32px rgba(43, 33, 24, 0.2);
            padding: 6px;
            z-index: 99999;
            display: none;
        }

        .bq-fp-month-portal.is-open {
            display: block;
        }

        .bq-fp-month-portal::-webkit-scrollbar {
            width: 5px;
        }

        .bq-fp-month-portal::-webkit-scrollbar-thumb {
            background: #d5c7b2;
            border-radius: 99px;
        }

        .bq-fp-month-item {
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #2b2118;
            text-align: left;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.15s, color 0.15s;
        }

        .bq-fp-month-item:hover {
            background: #efe5d4;
            color: #2b2118;
        }

        .bq-fp-month-item.is-active {
            background: #246c3f;
            color: #ffffff;
        }

        .flatpickr-current-month .numInputWrapper {
            width: 52px !important;
            display: inline-flex !important;
            align-items: center !important;
        }

        .flatpickr-current-month input.cur-year {
            font-weight: 600 !important;
            font-size: 0.96rem !important;
            color: #7c6f60 !important;
            padding: 0 2px !important;
            height: 28px !important;
            pointer-events: none;
        }

        .flatpickr-current-month .numInputWrapper span {
            display: none !important;
        }

        /* Panah Kiri & Kanan Sejajar Persis di Tengah Vertikal */
        .flatpickr-months .flatpickr-prev-month,
        .flatpickr-months .flatpickr-next-month {
            position: absolute !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            width: 30px !important;
            height: 30px !important;
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 9px !important;
            fill: #3f3326 !important;
            color: #3f3326 !important;
            transition: background-color 0.15s, fill 0.15s;
        }

        .flatpickr-months .flatpickr-prev-month {
            left: 8px !important;
        }

        .flatpickr-months .flatpickr-next-month {
            right: 8px !important;
        }

        .flatpickr-months .flatpickr-prev-month:hover,
        .flatpickr-months .flatpickr-next-month:hover {
            background: rgba(43, 33, 24, 0.08) !important;
            fill: #246c3f !important;
        }

        .flatpickr-months .flatpickr-prev-month svg,
        .flatpickr-months .flatpickr-next-month svg {
            width: 12px !important;
            height: 12px !important;
        }

        .flatpickr-innerContainer {
            position: relative !important;
            z-index: 1 !important;
        }

        .flatpickr-weekdays {
            background: transparent !important;
            margin-bottom: 4px !important;
        }

        span.flatpickr-weekday {
            background: transparent !important;
            color: #6f6253 !important;
            font-weight: 700 !important;
            font-size: 0.78rem !important;
        }

        .flatpickr-days,
        .dayContainer {
            width: 282px !important;
            min-width: 282px !important;
            max-width: 282px !important;
        }

        .flatpickr-day {
            color: #2b2118 !important;
            font-weight: 600 !important;
            border-radius: 10px !important;
            height: 38px !important;
            line-height: 38px !important;
            max-width: 38px !important;
            margin: 1px !important;
            border: none !important;
        }

        .flatpickr-day:hover {
            background: #efe5d4 !important;
            color: #2b2118 !important;
        }

        .flatpickr-day.today {
            border: 1.5px solid #246c3f !important;
        }

        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover,
        .flatpickr-day.prevMonthDay,
        .flatpickr-day.nextMonthDay {
            color: #c2b8a9 !important;
            background: transparent !important;
        }

        /* Tanggal terpilih & ujung blok range (Hijau Tua Barber'Q) */
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected:hover,
        .flatpickr-day.startRange:hover,
        .flatpickr-day.endRange:hover {
            background: #246c3f !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            border-radius: 10px !important;
            box-shadow: 0 4px 10px rgba(36, 108, 63, 0.28) !important;
        }

        /* Blok tanggal di tengah rentang (Hijau Lembut) */
        .flatpickr-day.inRange {
            background: #e1f1e7 !important;
            color: #1f5c35 !important;
            border-radius: 8px !important;
            box-shadow: -3px 0 0 #e1f1e7, 3px 0 0 #e1f1e7 !important;
        }
    </style>

    @php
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
                <form method="POST" action="{{ route('admin.jadwal.store') }}" class="bq-cutiform__form" id="form-cuti-capster">
                    @csrf
                    <!-- 1. CAPSTER -->
                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-capster-btn">Capster</label>
                        <input type="hidden" name="capster_id" id="cuti-capster" value="{{ old('capster_id') }}" required>

                        <div class="bq-capster-dd" id="cuti-capster-dd">
                            <button type="button" class="bq-capster-dd__trigger" id="cuti-capster-btn"
                                aria-expanded="false" aria-controls="cuti-capster-menu">
                                <span id="cuti-capster-label">-- Pilih Capster --</span>
                                <svg class="bq-capster-dd__arrow" width="15" height="15" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>

                            <div class="bq-capster-dd__menu" id="cuti-capster-menu" role="listbox">
                                <div class="bq-capster-dd__item {{ old('capster_id') == '' ? 'is-selected' : '' }}"
                                    data-value="" role="option">
                                    <span>-- Pilih Capster --</span>
                                    <span class="bq-capster-dd__check" aria-hidden="true">&#10003;</span>
                                </div>
                                @foreach ($capsters->where('status', 'Aktif') as $c)
                                    <div class="bq-capster-dd__item {{ (string) old('capster_id') === (string) $c->id ? 'is-selected' : '' }}"
                                        data-value="{{ $c->id }}" role="option">
                                        <span>{{ $c->nama }}</span>
                                        <span class="bq-capster-dd__check" aria-hidden="true">&#10003;</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- 2. JENIS CUTI / LIBUR -->
                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-jenis">Jenis Cuti / Libur</label>
                        <select name="jenis_cuti" id="cuti-jenis" class="form-select" required>
                            <option value="Libur Mingguan">Libur Mingguan (1 Hari · Mulai H+15)</option>
                            <option value="Cuti Tahunan">Cuti Tahunan (Kuota 12 Hari/Tahun)</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Libur">Libur</option>
                        </select>
                    </div>

                    <!-- 3. PILIH TANGGAL -->
                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-tanggal-picker" id="label-cuti-tanggal">
                            Tanggal Libur Mingguan
                        </label>
                        <div class="bq-date-picker-wrap">
                            <span class="bq-date-picker-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </span>
                            <input type="text" id="cuti-tanggal-picker" class="form-control"
                                placeholder="Pilih tanggal..." readonly required>
                        </div>
                        <small class="text-muted d-block mt-1" id="hint-cuti-tanggal">
                            Libur mingguan dipilih 1 hari mulai {{ date('d M Y', strtotime('+15 days')) }} ke depan.
                        </small>

                        <input type="hidden" name="tanggal_mulai" id="cuti-mulai" required>
                        <input type="hidden" name="tanggal_selesai" id="cuti-selesai" required>
                    </div>

                    <!-- 4. KETERANGAN -->
                    <div class="bq-cutiform__field">
                        <label class="form-label" for="cuti-keterangan">Keterangan</label>
                        <input type="text" name="keterangan" id="cuti-keterangan" class="form-control"
                            placeholder="Opsional (misal: Libur rutin / Mudik)">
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
                                            class="bq-avatar">{{ \Illuminate\Support\Str::of($g['capster']->nama ?? '')->explode(' ')->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        // Custom Dropdown Capster
        (function () {
            const ddBtn = document.getElementById('cuti-capster-btn');
            const ddMenu = document.getElementById('cuti-capster-menu');
            const ddLabel = document.getElementById('cuti-capster-label');
            const ddHidden = document.getElementById('cuti-capster');

            if (!ddBtn || !ddMenu || !ddLabel || !ddHidden) return;

            const ddItems = ddMenu.querySelectorAll('.bq-capster-dd__item');

            function tutupDdCapster() {
                ddMenu.classList.remove('is-open');
                ddBtn.setAttribute('aria-expanded', 'false');
            }

            function bukaDdCapster() {
                ddMenu.classList.add('is-open');
                ddBtn.setAttribute('aria-expanded', 'true');
                const selected = ddMenu.querySelector('.bq-capster-dd__item.is-selected');
                if (selected) {
                    selected.scrollIntoView({ block: 'nearest' });
                }
            }

            function sinkronAwalCapster() {
                if (!ddHidden.value) return;
                ddItems.forEach((item) => {
                    const isMatch = String(item.dataset.value) === String(ddHidden.value);
                    item.classList.toggle('is-selected', isMatch);
                    if (isMatch) {
                        ddLabel.textContent = item.querySelector('span').textContent.trim();
                    }
                });
            }

            ddBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (ddMenu.classList.contains('is-open')) {
                    tutupDdCapster();
                } else {
                    bukaDdCapster();
                }
            });

            ddItems.forEach((item) => {
                item.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const val = item.dataset.value || '';
                    ddHidden.value = val;
                    ddLabel.textContent = item.querySelector('span').textContent.trim();

                    ddItems.forEach((el) => el.classList.remove('is-selected'));
                    item.classList.add('is-selected');

                    ddHidden.dispatchEvent(new Event('change', { bubbles: true }));
                    tutupDdCapster();
                });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('#cuti-capster-dd')) {
                    tutupDdCapster();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    tutupDdCapster();
                }
            });

            sinkronAwalCapster();
        })();

        const jenisSelect = document.getElementById('cuti-jenis');
        const pickerInput = document.getElementById('cuti-tanggal-picker');
        const mulaiInput = document.getElementById('cuti-mulai');
        const selesaiInput = document.getElementById('cuti-selesai');
        const labelTanggal = document.getElementById('label-cuti-tanggal');
        const hintTanggal = document.getElementById('hint-cuti-tanggal');
        const formCuti = document.getElementById('form-cuti-capster');

        const todayStr = "{{ date('Y-m-d') }}";
        const minMingguanStr = "{{ date('Y-m-d', strtotime('+15 days')) }}";

        const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanPendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const bulanPanjang = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        let fpInstance = null;
        let monthPortalEl = null;

        function tutupPortalBulan() {
            if (monthPortalEl) {
                monthPortalEl.classList.remove('is-open');
            }
        }

        function formatYMD(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function formatTeksCantik(dateObj, pakaiHari = true) {
            const hari = hariIndo[dateObj.getDay()];
            const tgl = dateObj.getDate();
            const bln = bulanPendek[dateObj.getMonth()];
            const thn = dateObj.getFullYear();
            return pakaiHari ? `${hari}, ${tgl} ${bln} ${thn}` : `${tgl} ${bln} ${thn}`;
        }

        function pasangCustomDropdownBulan(fp) {
            const currentMonthEl = fp.calendarContainer.querySelector('.flatpickr-current-month');
            if (!currentMonthEl || currentMonthEl.querySelector('.bq-fp-month-btn')) return;

            if (!monthPortalEl) {
                monthPortalEl = document.createElement('div');
                monthPortalEl.className = 'bq-fp-month-portal';
                document.body.appendChild(monthPortalEl);

                // Cegah Flatpickr menganggap klik menu bulan sebagai klik di luar kalender
                monthPortalEl.addEventListener('mousedown', (e) => e.stopPropagation());
                monthPortalEl.addEventListener('click', (e) => e.stopPropagation());
            }

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'bq-fp-month-btn';
            btn.innerHTML = `
                <span class="bq-fp-month-text">${bulanPanjang[fp.currentMonth]}</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            `;

            function renderBulan() {
                btn.querySelector('.bq-fp-month-text').textContent = bulanPanjang[fp.currentMonth];
                monthPortalEl.innerHTML = '';
                bulanPanjang.forEach((namaBln, idx) => {
                    const item = document.createElement('div');
                    item.className = 'bq-fp-month-item' + (idx === fp.currentMonth ? ' is-active' : '');
                    item.textContent = namaBln;

                    item.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        fp.changeMonth(idx, false);
                        tutupPortalBulan();
                        renderBulan();
                    });

                    monthPortalEl.appendChild(item);
                });
            }

            btn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                e.stopPropagation();
            });

            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const willOpen = !monthPortalEl.classList.contains('is-open');
                tutupPortalBulan();

                if (willOpen) {
                    renderBulan();
                    const rect = btn.getBoundingClientRect();
                    monthPortalEl.style.left = Math.max(12, rect.left - 16) + 'px';
                    monthPortalEl.style.top = (rect.bottom + 6) + 'px';
                    monthPortalEl.classList.add('is-open');
                }
            });

            fp._syncCustomMonth = renderBulan;
            currentMonthEl.insertBefore(btn, currentMonthEl.firstChild);
            renderBulan();
        }

        document.addEventListener('mousedown', tutupPortalBulan);
        window.addEventListener('scroll', tutupPortalBulan, true);
        window.addEventListener('resize', tutupPortalBulan);

        function initKalenderCuti() {
            tutupPortalBulan();
            if (fpInstance) {
                fpInstance.destroy();
            }

            mulaiInput.value = '';
            selesaiInput.value = '';
            pickerInput.value = '';

            const isLiburMingguan = jenisSelect.value === 'Libur Mingguan';
            const minMingguanDate = new Date(minMingguanStr + 'T00:00:00');
            const minMingguanLabel = formatTeksCantik(minMingguanDate, true);

            const baseOptions = {
                locale: 'id',
                dateFormat: 'Y-m-d',
                disableMobile: true,
                onReady: function (selectedDates, dateStr, instance) {
                    pasangCustomDropdownBulan(instance);
                },
                onMonthChange: function (selectedDates, dateStr, instance) {
                    if (instance._syncCustomMonth) instance._syncCustomMonth();
                },
                onClose: function () {
                    tutupPortalBulan();
                }
            };

            if (isLiburMingguan) {
                labelTanggal.textContent = 'Tanggal Libur Mingguan';
                pickerInput.placeholder = `Mulai ${minMingguanLabel}`;
                hintTanggal.textContent = `Libur mingguan dipilih 1 hari mulai ${minMingguanLabel} ke depan (di luar 14 hari booking pelanggan).`;

                fpInstance = flatpickr(pickerInput, {
                    ...baseOptions,
                    mode: 'single',
                    minDate: minMingguanStr,
                    onChange: function (selectedDates) {
                        if (selectedDates.length === 1) {
                            const d = selectedDates[0];
                            const ymd = formatYMD(d);
                            mulaiInput.value = ymd;
                            selesaiInput.value = ymd;
                            pickerInput.value = formatTeksCantik(d, true);
                        } else {
                            mulaiInput.value = '';
                            selesaiInput.value = '';
                            pickerInput.value = '';
                        }
                    }
                });
            } else {
                labelTanggal.textContent = 'Rentang Tanggal (Dari – Sampai)';
                pickerInput.placeholder = 'Pilih tanggal mulai s/d selesai';
                hintTanggal.textContent = 'Blok rentang tanggal atau klik tanggal yang sama 2 kali untuk memilih 1 hari saja.';

                fpInstance = flatpickr(pickerInput, {
                    ...baseOptions,
                    mode: 'range',
                    minDate: todayStr,
                    onChange: function (selectedDates) {
                        if (selectedDates.length === 1) {
                            const d = selectedDates[0];
                            const ymd = formatYMD(d);
                            mulaiInput.value = ymd;
                            selesaiInput.value = ymd;
                            pickerInput.value = formatTeksCantik(d, true);
                        } else if (selectedDates.length === 2) {
                            const d1 = selectedDates[0];
                            const d2 = selectedDates[1];
                            const startYmd = formatYMD(d1);
                            const endYmd = formatYMD(d2);
                            mulaiInput.value = startYmd;
                            selesaiInput.value = endYmd;

                            if (startYmd === endYmd) {
                                pickerInput.value = `${formatTeksCantik(d1, true)} (1 hari)`;
                            } else {
                                pickerInput.value = `${formatTeksCantik(d1, false)} s/d ${formatTeksCantik(d2, false)}`;
                            }
                        } else {
                            mulaiInput.value = '';
                            selesaiInput.value = '';
                            pickerInput.value = '';
                        }
                    }
                });
            }
        }

        if (jenisSelect) {
            jenisSelect.addEventListener('change', initKalenderCuti);
            initKalenderCuti();
        }

        if (formCuti) {
            formCuti.addEventListener('submit', function (e) {
                if (!document.getElementById('cuti-capster').value) {
                    e.preventDefault();
                    alert('Silakan pilih capster terlebih dahulu.');
                    document.getElementById('cuti-capster-btn').focus();
                    return;
                }
                if (!mulaiInput.value || !selesaiInput.value) {
                    e.preventDefault();
                    alert('Silakan pilih tanggal cuti / libur terlebih dahulu.');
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