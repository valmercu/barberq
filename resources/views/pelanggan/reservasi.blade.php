@extends('layouts.pelanggan')

@section('title', "Booking Online — Barber'Q")

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        /* =========================================================
           BACKGROUND PATTERN JAM & KURSI BARBER (SERAGAM ADMIN)
           ========================================================= */
        .bq-booking {
            background-color: #f5ebd9 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23cbb89c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' opacity='0.34'%3E%3Ccircle cx='55' cy='55' r='31'/%3E%3Ccircle cx='55' cy='55' r='26'/%3E%3Cline x1='55' y1='32' x2='55' y2='35'/%3E%3Cline x1='78' y1='55' x2='75' y2='55'/%3E%3Cline x1='55' y1='78' x2='55' y2='75'/%3E%3Cline x1='32' y1='55' x2='35' y2='55'/%3E%3Cpolyline points='55 39 55 55 66 61'/%3E%3Ccircle cx='55' cy='55' r='2.5' fill='%23cbb89c'/%3E%3Crect x='145' y='30' width='40' height='26' rx='8'/%3E%3Crect x='156' y='21' width='18' height='9' rx='4'/%3E%3Crect x='141' y='60' width='48' height='11' rx='5'/%3E%3Cline x1='137' y1='52' x2='137' y2='67'/%3E%3Cline x1='193' y1='52' x2='193' y2='67'/%3E%3Cline x1='165' y1='71' x2='165' y2='86'/%3E%3Cpath d='M148 86 h34'/%3E%3Cpath d='M152 78 h26'/%3E%3Crect x='35' y='140' width='40' height='26' rx='8'/%3E%3Crect x='46' y='131' width='18' height='9' rx='4'/%3E%3Crect x='31' y='170' width='48' height='11' rx='5'/%3E%3Cline x1='27' y1='162' x2='27' y2='177'/%3E%3Cline x1='83' y1='162' x2='83' y2='177'/%3E%3Cline x1='55' y1='181' x2='55' y2='196'/%3E%3Cpath d='M38 196 h34'/%3E%3Cpath d='M42 188 h26'/%3E%3Ccircle cx='165' cy='165' r='31'/%3E%3Ccircle cx='165' cy='165' r='26'/%3E%3Cline x1='165' y1='142' x2='165' y2='145'/%3E%3Cline x1='188' y1='165' x2='185' y2='165'/%3E%3Cline x1='165' y1='188' x2='165' y2='185'/%3E%3Cline x1='142' y1='165' x2='145' y2='165'/%3E%3Cpolyline points='165 149 165 165 176 171'/%3E%3Ccircle cx='165' cy='165' r='2.5' fill='%23cbb89c'/%3E%3C/g%3E%3C/svg%3E") !important;
            background-repeat: repeat !important;
            background-size: 220px 220px !important;
        }

        /* Rapikan input tanggal agar menyatu dengan tema & tanpa ikon ganda */
        .bq-date-field {
            cursor: pointer;
            position: relative;
        }

        .bq-date-field input.form-control,
        .bq-date-field input.flatpickr-input,
        .bq-date-field input.bq-date-display {
            background: transparent !important;
            border: 0 !important;
            font-weight: 600;
            color: inherit;
            cursor: pointer;
            width: 100%;
            outline: none;
            box-shadow: none !important;
            padding-left: 0 !important;
        }

        /* =========================================================
           1. UI KARTU BAGIAN LAYANAN (DESKTOP & MOBILE)
           ========================================================= */
        .bq-srv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
        }

        @media (max-width: 640px) {
            .bq-srv-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 10px;
            }
        }

        .bq-srv-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            min-width: 0;
            text-align: left;
            padding: 15px 16px;
            border-radius: 16px;
            background: #fbf8f1;
            border: 1.5px solid #dfd3be;
            color: #2b2118;
            cursor: pointer;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease, transform 0.14s ease;
        }

        .bq-srv-card:hover {
            background: #f5ede0;
            border-color: #c5b394;
        }

        .bq-srv-card:active {
            transform: scale(0.99);
        }

        .bq-srv-card.is-selected {
            background: #eef6f0;
            border-color: #246c3f;
            box-shadow: 0 0 0 3px rgba(36, 108, 63, 0.14);
        }

        .bq-srv-card__top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            min-width: 0;
        }

        .bq-srv-card__name {
            font-size: 0.94rem;
            font-weight: 700;
            line-height: 1.35;
            color: #2b2118;
            min-width: 0;
            word-break: break-word;
        }

        .bq-srv-card__dur {
            flex-shrink: 0;
            padding: 3px 10px;
            border-radius: 999px;
            background: #efe5d4;
            color: #4a3c2d;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .bq-srv-card.is-selected .bq-srv-card__dur {
            background: #246c3f;
            color: #ffffff;
        }

        .bq-srv-card__foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding-top: 10px;
            border-top: 1px dashed #e2d6c2;
        }

        .bq-srv-card__price {
            font-size: 0.98rem;
            font-weight: 800;
            color: #246c3f;
            white-space: nowrap;
        }

        .bq-srv-card__badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.76rem;
            font-weight: 700;
            color: #7c6f60;
            flex-shrink: 0;
        }

        .bq-srv-card.is-selected .bq-srv-card__badge {
            color: #246c3f;
        }

        .bq-srv-card__radio {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            border: 1.5px solid #bfb096;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            font-size: 11px;
            color: transparent;
            flex-shrink: 0;
        }

        .bq-srv-card.is-selected .bq-srv-card__radio {
            border-color: #246c3f;
            background: #246c3f;
            color: #ffffff;
        }

        /* Elemen navigasi khusus HP disembunyikan di Desktop */
        .bq-mobile-bar,
        .bq-mob-back-btn {
            display: none;
        }

        /* =========================================================
           2. ALUR STEP-BY-STEP KHUSUS TAMPILAN HP (<= 960px)
           Desain kartu tetap sama, hanya alurnya dibuat per-tahap
           ========================================================= */
        @media (max-width: 960px) {
            html,
            body {
                max-width: 100%;
                overflow-x: clip;
            }

            .bq-booking {
                overflow-x: clip;
                padding-bottom: 92px !important;
            }

            .bq-booking .bq-container {
                padding-inline: 16px !important;
                max-width: 100% !important;
            }

            .bq-booking__head {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 14px !important;
                margin-bottom: 16px !important;
            }

            .bq-booking__title {
                font-size: 1.7rem !important;
                line-height: 1.15 !important;
            }

            .bq-booking__head .bq-lead {
                display: none !important;
            }

            /* Stepper Bulat Bisa Diklik untuk Pindah Tahap di HP */
            .bq-stepper {
                width: 100% !important;
                max-width: 100% !important;
                justify-content: space-between !important;
            }

            .bq-step {
                min-width: 0 !important;
                flex: 1 1 0 !important;
                cursor: pointer;
                -webkit-tap-highlight-color: transparent;
            }

            .bq-step__label {
                font-size: 0.7rem !important;
            }

            /* Susun Kolom Utama & Ringkasan */
            .bq-booking__grid {
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 14px !important;
            }

            .bq-booking__main,
            .bq-summary {
                min-width: 0 !important;
                width: 100% !important;
            }

            /* Tampilkan hanya panel yang sesuai tahap aktif di HP */
            .bq-booking[data-mob-view="1"] #sec-capster,
            .bq-booking[data-mob-view="1"] #sec-jadwal,
            .bq-booking[data-mob-view="1"] #sec-data,
            .bq-booking[data-mob-view="1"] #sec-ringkasan {
                display: none !important;
            }

            .bq-booking[data-mob-view="2"] #sec-layanan,
            .bq-booking[data-mob-view="2"] #sec-jadwal,
            .bq-booking[data-mob-view="2"] #sec-data,
            .bq-booking[data-mob-view="2"] #sec-ringkasan {
                display: none !important;
            }

            .bq-booking[data-mob-view="3"] #sec-layanan,
            .bq-booking[data-mob-view="3"] #sec-capster,
            .bq-booking[data-mob-view="3"] #sec-data,
            .bq-booking[data-mob-view="3"] #sec-ringkasan {
                display: none !important;
            }

            .bq-booking[data-mob-view="4"] #sec-layanan,
            .bq-booking[data-mob-view="4"] #sec-capster,
            .bq-booking[data-mob-view="4"] #sec-jadwal {
                display: none !important;
            }

            @keyframes bqStepFade {
                from {
                    opacity: 0;
                    transform: translateY(6px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .bq-panel,
            .bq-summary {
                animation: bqStepFade 0.2s ease;
            }

            .bq-panel {
                padding: 18px 14px !important;
                border-radius: 20px !important;
                margin-bottom: 14px !important;
            }

            .bq-panel__head {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 6px 10px !important;
                margin-bottom: 14px !important;
            }

            .bq-panel__head h2 {
                font-size: 1.02rem !important;
                margin: 0 !important;
            }

            .bq-panel__head p {
                width: 100%;
                font-size: 0.78rem !important;
                order: 3;
            }

            /* Tombol Kembali Ringkas di Pojok Kanan Panel (Khusus HP) */
            .bq-mob-back-btn {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 5px 11px;
                border-radius: 999px;
                background: #efe5d4;
                border: 1px solid #dfd3be;
                color: #2b2118;
                font-size: 0.74rem;
                font-weight: 700;
                cursor: pointer;
                -webkit-tap-highlight-color: transparent;
                order: 2;
            }

            .bq-mob-back-btn:active {
                background: #e3d5bd;
            }

            /* Capster Grid: 2 Kolom Rapi di HP */
            .bq-capster-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 10px !important;
            }

            .bq-capster-choice {
                padding: 16px 10px !important;
                border-radius: 16px !important;
                -webkit-tap-highlight-color: transparent;
            }

            /* Tanggal & Jam di HP */
            .bq-schedule {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 8px !important;
            }

            .bq-date-field {
                width: 100% !important;
            }

            .bq-slot-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 8px !important;
            }

            .bq-slot {
                min-height: 44px !important;
                font-size: 0.82rem !important;
                padding: 8px 6px !important;
                -webkit-tap-highlight-color: transparent;
            }

            /* Form Pemesan 1 Kolom & Font 16px Anti Auto-Zoom HP */
            .bq-form-grid {
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 12px !important;
            }

            .bq-input {
                font-size: 16px !important;
                min-height: 48px !important;
                border-radius: 12px !important;
            }

            /* Ringkasan Card di Tahap 4 */
            .bq-summary {
                position: static !important;
                border-radius: 20px !important;
                padding: 18px 16px !important;
            }

            .bq-summary #btn-open-confirm {
                display: none !important;
            }

            /* Sticky Checkout Bar di Bawah Layar HP */
            .bq-mobile-bar {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 990;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 10px 16px calc(10px + env(safe-area-inset-bottom));
                background: rgba(253, 251, 247, 0.97);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-top: 1.5px solid #e4d8c4;
                box-shadow: 0 -8px 24px rgba(43, 33, 24, 0.1);
            }

            .bq-mobile-bar__info {
                flex: 1 1 auto;
                min-width: 0;
                display: flex;
                flex-direction: column;
            }

            .bq-mobile-bar__meta {
                font-size: 0.74rem;
                font-weight: 600;
                color: #7c6f60;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .bq-mobile-bar__price {
                font-size: 1.05rem;
                font-weight: 900;
                color: #2b2118;
                line-height: 1.2;
            }

            .bq-mobile-bar__btn {
                flex-shrink: 0;
                padding: 12px 16px !important;
                border-radius: 13px !important;
                font-size: 0.88rem !important;
                font-weight: 800 !important;
                white-space: nowrap;
            }

            /* Modal Konfirmasi Bottom-Sheet di HP */
            .bq-dialog[open] {
                margin: auto auto 0 auto !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }

            .bq-dialog__card--confirm {
                border-radius: 24px 24px 0 0 !important;
                max-height: 90dvh;
                overflow-y: auto;
                padding-bottom: calc(18px + env(safe-area-inset-bottom)) !important;
            }
        }

        /* Desain Popup Kalender Tema Barber'Q (Seragam dengan Admin) */
        .flatpickr-calendar {
            background: #fdfbf7 !important;
            border: 1px solid #eadfce !important;
            border-radius: 20px !important;
            box-shadow: 0 14px 34px rgba(43, 33, 24, 0.14) !important;
            padding: 14px !important;
            width: min(312px, calc(100vw - 24px)) !important;
            box-sizing: border-box !important;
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
            width: 100% !important;
        }

        .flatpickr-rContainer,
        .flatpickr-weekdays,
        .flatpickr-days,
        .dayContainer {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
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

        .flatpickr-day {
            color: #2b2118 !important;
            font-weight: 600 !important;
            border-radius: 10px !important;
            height: 38px !important;
            line-height: 38px !important;
            max-width: calc(100% / 7 - 2px) !important;
            flex-basis: calc(100% / 7 - 2px) !important;
            margin: 1px !important;
            border: none !important;
        }

        .flatpickr-day:hover:not(.flatpickr-disabled) {
            background: #efe5d4 !important;
            color: #2b2118 !important;
        }

        .flatpickr-day.today:not(.selected) {
            border: 1.5px solid #246c3f !important;
            color: #246c3f !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.selected:hover {
            background: #246c3f !important;
            border-color: #246c3f !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            border-radius: 10px !important;
            box-shadow: 0 4px 10px rgba(36, 108, 63, 0.28) !important;
        }

        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover,
        .flatpickr-day.prevMonthDay,
        .flatpickr-day.nextMonthDay {
            color: #c2b8a9 !important;
            background: transparent !important;
        }
    </style>

    @include('pelanggan.partials.simple-nav', ['backUrl' => route('booking.index'), 'backLabel' => 'Beranda'])

    @php
        $foto = ['capster-1.jpg', 'capster-2.jpg', 'capster-3.jpg'];
        $tanggalHariIni = date('Y-m-d');
        $tanggalMaksimal = date('Y-m-d', strtotime('+14 days'));
    @endphp

    <main class="bq-page bq-booking" id="bq-booking-root" data-mob-view="1">
        <div class="bq-container">
            <div class="bq-booking__head">
                <div>
                    <p class="bq-eyebrow">Booking Online</p>
                    <h1 class="bq-booking__title">Pilih jadwal cukurmu.</h1>
                    <p class="bq-lead">Empat langkah singkat: pilih layanan, capster, tanggal, lalu isi data
                        pemesan. Slot yang tampil sudah otomatis menyesuaikan ketersediaan.</p>
                </div>

                <div class="bq-stepper" id="bq-stepper">
                    <div class="bq-step is-active" data-step="1" role="button" tabindex="0">
                        <span class="bq-step__num">1</span>
                        <span class="bq-step__label">Layanan</span>
                    </div>
                    <div class="bq-step" data-step="2" role="button" tabindex="0">
                        <span class="bq-step__num">2</span>
                        <span class="bq-step__label">Capster</span>
                    </div>
                    <div class="bq-step" data-step="3" role="button" tabindex="0">
                        <span class="bq-step__num">3</span>
                        <span class="bq-step__label">Tanggal</span>
                    </div>
                    <div class="bq-step" data-step="4" role="button" tabindex="0">
                        <span class="bq-step__num">4</span>
                        <span class="bq-step__label">Konfirmasi</span>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="bq-form-error" role="alert">
                    <div>
                        <strong>Booking belum bisa diproses.</strong>
                        <ul>
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form id="form-booking" method="POST" action="{{ route('booking.store') }}" novalidate>
                @csrf
                <input type="hidden" name="layanan_harga_id" id="layanan_id" value="{{ old('layanan_harga_id') }}">
                <input type="hidden" name="capster_id" id="capster_id" value="{{ old('capster_id') }}">
                <input type="hidden" name="slot_jam" id="slot_jam" value="{{ old('slot_jam') }}">

                <div class="bq-booking__grid">
                    <div class="bq-booking__main">
                        {{-- 1. Layanan --}}
                        <section class="bq-panel" id="sec-layanan">
                            <div class="bq-panel__head">
                                <h2>1. Pilih layanan</h2>
                                <p>Durasi menentukan jumlah slot</p>
                            </div>

                            <div class="bq-srv-grid" id="pilihan-layanan">
                                @foreach ($layanans as $l)
                                    <button type="button" class="bq-srv-card" data-layanan="{{ $l->id }}"
                                        data-nama="{{ $l->nama_layanan }}" data-harga="{{ $l->harga }}"
                                        data-durasi="{{ $l->durasi }}">
                                        <span class="bq-srv-card__top">
                                            <span class="bq-srv-card__name">{{ $l->nama_layanan }}</span>
                                            <span class="bq-srv-card__dur">{{ $l->durasi }} Jam</span>
                                        </span>
                                        <span class="bq-srv-card__foot">
                                            <span class="bq-srv-card__price">Rp {{ number_format($l->harga, 0, ',', '.') }}</span>
                                            <span class="bq-srv-card__badge">
                                                <span class="bq-srv-card__text">Pilih</span>
                                                <span class="bq-srv-card__radio" aria-hidden="true">&#10003;</span>
                                            </span>
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </section>

                        {{-- 2. Capster --}}
                        <section class="bq-panel" id="sec-capster">
                            <div class="bq-panel__head">
                                <h2>2. Pilih capster</h2>
                                <button type="button" class="bq-mob-back-btn" data-go-step="1">&larr; Layanan</button>
                                <p>Status ketersediaan menyesuaikan tanggal dipilih</p>
                            </div>

                            <div class="bq-capster-grid" id="pilihan-capster">
                                @foreach ($capsters as $index => $c)
                                    @php
                                        $tanggalLiburList = $c->jadwalCapsters
                                            ->where('is_aktif', false)
                                            ->pluck('tanggal')
                                            ->map(fn($t) => \Carbon\Carbon::parse($t)->format('Y-m-d'))
                                            ->values()
                                            ->all();
                                        $sedangLibur = in_array(old('tanggal', $tanggalHariIni), $tanggalLiburList);
                                        $fotoUrl = $c->foto && file_exists(public_path($c->foto))
                                            ? asset($c->foto)
                                            : asset('images/barberq/' . $foto[$index % count($foto)]);
                                    @endphp

                                    <button type="button"
                                        class="bq-capster-choice {{ $sedangLibur ? 'is-off' : '' }}"
                                        data-capster="{{ $c->id }}"
                                        data-nama="{{ $c->nama }}"
                                        data-libur="{{ $sedangLibur ? '1' : '0' }}"
                                        data-libur-dates='@json($tanggalLiburList)'
                                        @disabled($sedangLibur)>
                                        <span class="bq-capster-choice__avatar">
                                            <img src="{{ $fotoUrl }}"
                                                alt="Capster {{ $c->nama }}"
                                                style="width: 100%; height: 100%; object-fit: cover; object-position: center 15%;"
                                                loading="lazy">
                                        </span>
                                        <span class="bq-capster-choice__name">{{ $c->nama }}</span>
                                        <span class="bq-capster-choice__status">
                                            {{ $sedangLibur ? (old('tanggal', $tanggalHariIni) === $tanggalHariIni ? 'Libur hari ini' : 'Libur tanggal ini') : 'Aktif' }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </section>

                        {{-- 3. Tanggal & slot --}}
                        <section class="bq-panel" id="sec-jadwal">
                            <div class="bq-panel__head">
                                <h2>3. Pilih tanggal &amp; jam</h2>
                                <button type="button" class="bq-mob-back-btn" data-go-step="2">&larr; Capster</button>
                                <p>Booking maksimal 14 hari ke depan</p>
                            </div>

                            <div class="bq-schedule">
                                <label class="bq-date-field" for="tanggal">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                        <path d="M8 3v4M16 3v4M3 11h18"></path>
                                    </svg>
                                    <input type="text" id="tanggal" name="tanggal"
                                        data-min="{{ $tanggalHariIni }}"
                                        data-max="{{ $tanggalMaksimal }}"
                                        value="{{ old('tanggal', $tanggalHariIni) }}" readonly required>
                                </label>
                                <span class="bq-slot-hint" style="color: var(--bq-muted); font-size: 11px;">
                                    Jam operasional 09:00 &ndash; 21:00 WIB
                                </span>
                            </div>

                            <div class="bq-slot-grid" id="slot-container">
                                <span class="bq-slot-note" style="grid-column: 1 / -1; color: var(--bq-muted); margin: 0;">
                                    Pilih layanan, capster, dan tanggal terlebih dahulu untuk melihat slot jam kosong.
                                </span>
                            </div>

                            <div class="bq-legend">
                                <span><i></i> Tersedia</span>
                                <span><i></i> Dipilih</span>
                                <span><i></i> Penuh / lewat</span>
                            </div>
                        </section>

                        {{-- 4. Data pemesan --}}
                        <section class="bq-panel" id="sec-data">
                            <div class="bq-panel__head">
                                <h2>4. Data pemesan</h2>
                                <button type="button" class="bq-mob-back-btn" data-go-step="3">&larr; Jam</button>
                                <p>Dipakai untuk konfirmasi WhatsApp</p>
                            </div>

                            <div class="bq-form-grid">
                                <div class="bq-field">
                                    <label for="nama">Nama lengkap</label>
                                    <input type="text" class="bq-input" id="nama" name="nama"
                                        value="{{ old('nama') }}" placeholder="Masukkan nama lengkap"
                                        pattern="[a-zA-Z\s\.\'-]+" title="Nama hanya boleh berisi huruf dan spasi"
                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s\.\'-]/g, '')" required>
                                </div>

                                <div class="bq-field">
                                    <label for="no_hp">Nomor WhatsApp</label>
                                    <input type="tel" class="bq-input" id="no_hp" name="no_hp"
                                        value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                                        inputmode="numeric" maxlength="15" pattern="08[0-9]{7,13}"
                                        title="Nomor HP harus diawali 08 dan berisi 9–15 digit angka"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Ringkasan --}}
                    <aside class="bq-summary" id="sec-ringkasan" aria-label="Ringkasan booking">
                        <h2 class="bq-summary__title">Ringkasan</h2>

                        <div class="bq-summary__row">
                            <span>Layanan</span>
                            <strong id="ringkasan-layanan">&mdash;</strong>
                        </div>
                        <div class="bq-summary__row">
                            <span>Capster</span>
                            <strong id="ringkasan-capster">&mdash;</strong>
                        </div>
                        <div class="bq-summary__row">
                            <span>Tanggal</span>
                            <strong id="ringkasan-tanggal">&mdash;</strong>
                        </div>

                        <div class="bq-summary__time" id="ringkasan-waktu-box">
                            <small>Waktu kedatangan</small>
                            <strong id="ringkasan-waktu">Belum dipilih</strong>
                        </div>

                        <div class="bq-summary__total">
                            <span>Total biaya</span>
                            <strong id="ringkasan-total">Rp 0</strong>
                        </div>

                        <button type="button" class="bq-btn bq-btn--green bq-btn--block" id="btn-open-confirm">
                            Konfirmasi Booking
                        </button>

                        <p class="bq-search-note" style="text-align: left; margin-top: 12px;">
                            Pastikan data sudah benar. Kode booking akan muncul di halaman bill setelah pesanan
                            dibuat.
                        </p>
                    </aside>
                </div>
            </form>
        </div>

        {{-- Sticky Checkout Bar Khusus Mobile --}}
        <div class="bq-mobile-bar" role="region" aria-label="Ringkasan cepat booking">
            <div class="bq-mobile-bar__info">
                <span class="bq-mobile-bar__meta" id="mob-ringkasan-meta">Pilih layanan dulu</span>
                <strong class="bq-mobile-bar__price" id="mob-ringkasan-total">Rp 0</strong>
            </div>
            <button type="button" class="bq-btn bq-btn--green bq-mobile-bar__btn" id="btn-open-confirm-mobile">
                Lanjut &rarr;
            </button>
        </div>
    </main>

    {{-- Dialog konfirmasi --}}
    <dialog class="bq-dialog" id="dialog-konfirmasi" aria-labelledby="judul-konfirmasi">
        <div class="bq-dialog__card bq-dialog__card--confirm">
            <div class="bq-dialog__top">
                <div>
                    <p class="bq-eyebrow">Langkah Terakhir</p>
                    <h2 class="bq-dialog__title" id="judul-konfirmasi">Konfirmasi booking</h2>
                </div>
                <button type="button" class="bq-dialog__close" data-bq-close aria-label="Tutup">&times;</button>
            </div>

            <div class="bq-dialog__body">
                <p class="bq-dialog__sub">
                    Periksa kembali data di bawah ini. Jika sudah benar, centang pernyataan lalu tekan
                    <strong>Ya, Buat Booking</strong>.
                </p>

                <dl class="bq-verify">
                    <div class="bq-verify__row">
                        <dt>Nama</dt>
                        <dd id="konf-nama">&mdash;</dd>
                    </div>
                    <div class="bq-verify__row">
                        <dt>No. WhatsApp</dt>
                        <dd id="konf-hp">&mdash;</dd>
                    </div>
                    <div class="bq-verify__row">
                        <dt>Layanan</dt>
                        <dd id="konf-layanan">&mdash;</dd>
                    </div>
                    <div class="bq-verify__row">
                        <dt>Capster</dt>
                        <dd id="konf-capster">&mdash;</dd>
                    </div>
                    <div class="bq-verify__row">
                        <dt>Tanggal</dt>
                        <dd id="konf-tanggal">&mdash;</dd>
                    </div>
                </dl>

                <div class="bq-verify__time">
                    <span>Waktu kedatangan</span>
                    <strong id="konf-waktu">&mdash;</strong>
                </div>

                <div class="bq-verify__total">
                    <span>Total biaya</span>
                    <strong id="konf-total">Rp 0</strong>
                </div>
            </div>

            <div class="bq-dialog__footer">
                <label class="bq-checkline" for="cek-data-benar">
                    <input type="checkbox" id="cek-data-benar">
                    <span>Saya sudah memeriksa dan memastikan data serta nomor WhatsApp di atas benar.</span>
                </label>

                <div class="bq-dialog__actions">
                    <button type="button" class="bq-btn bq-btn--dark bq-btn--block" id="btn-submit-final" disabled>
                        Ya, Buat Booking
                    </button>
                    <button type="button" class="bq-btn bq-btn--outline bq-btn--block" data-bq-close>
                        Ubah data
                    </button>
                </div>
            </div>
        </div>
    </dialog>

    @include('pelanggan.partials.footer')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        (function () {
            'use strict';

            var bookingRoot = document.getElementById('bq-booking-root');
            var form = document.getElementById('form-booking');
            var layananInput = document.getElementById('layanan_id');
            var capsterInput = document.getElementById('capster_id');
            var slotInput = document.getElementById('slot_jam');
            var tanggalInput = document.getElementById('tanggal');
            var namaInput = document.getElementById('nama');
            var hpInput = document.getElementById('no_hp');
            var slotContainer = document.getElementById('slot-container');
            var btnMobileAction = document.getElementById('btn-open-confirm-mobile');
            var slotUrl = @json(route('booking.cekSlot'));

            var state = {
                layanan: layananInput.value || '',
                layananNama: '',
                harga: 0,
                durasi: 0,
                capster: capsterInput.value || '',
                capsterNama: '',
                tanggal: tanggalInput.value || '',
                slot: slotInput.value || '',
                mobView: 1
            };

            var rupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            });

            var tanggalPanjang = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            var bulanPanjang = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            function isMobileScreen() {
                return window.innerWidth <= 960;
            }

            function setMobileStep(stepNum, shouldScroll) {
                var target = Math.max(1, Math.min(4, Number(stepNum) || 1));

                if (target >= 2 && !state.layanan) {
                    if (isMobileScreen()) {
                        window.bqToast('Pilih layanan terlebih dahulu.');
                    }
                    target = 1;
                } else if (target >= 3 && !state.capster) {
                    if (isMobileScreen()) {
                        window.bqToast('Pilih capster terlebih dahulu.');
                    }
                    target = 2;
                } else if (target >= 4 && !state.slot) {
                    if (isMobileScreen()) {
                        window.bqToast('Pilih slot jam terlebih dahulu.');
                    }
                    target = 3;
                }

                state.mobView = target;
                if (bookingRoot) {
                    bookingRoot.setAttribute('data-mob-view', String(target));
                }

                updateStepper();
                updateMobileActionBtn();

                if (shouldScroll && isMobileScreen()) {
                    var stepperEl = document.getElementById('bq-stepper');
                    if (stepperEl) {
                        var topPos = stepperEl.getBoundingClientRect().top + window.scrollY - 76;
                        window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
                    }
                }
            }

            function updateMobileActionBtn() {
                if (!btnMobileAction) {
                    return;
                }
                if (state.mobView === 4) {
                    btnMobileAction.innerHTML = 'Konfirmasi &rarr;';
                } else {
                    btnMobileAction.innerHTML = 'Lanjut &rarr;';
                }
            }

            function formatTanggal(value) {
                if (!value) {
                    return '—';
                }
                var parts = value.split('-');
                var date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
                return tanggalPanjang.format(date);
            }

            function formatJam(jam, durasi) {
                if (!jam) {
                    return 'Belum dipilih';
                }
                var mulai = parseInt(jam, 10);
                var selesai = mulai + (parseInt(durasi, 10) || 0);
                return String(mulai).padStart(2, '0') + ':00 - ' + String(selesai).padStart(2, '0') + ':00 WIB';
            }

            function updateSummary() {
                var totalFormatted = state.harga ? rupiah.format(state.harga) : 'Rp 0';

                document.getElementById('ringkasan-layanan').textContent = state.layananNama || '—';
                document.getElementById('ringkasan-capster').textContent = state.capsterNama || '—';
                document.getElementById('ringkasan-tanggal').textContent = formatTanggal(state.tanggal);
                document.getElementById('ringkasan-waktu').textContent = formatJam(state.slot, state.durasi);
                document.getElementById('ringkasan-total').textContent = totalFormatted;
                document.getElementById('ringkasan-waktu-box').classList.toggle('is-off', !state.slot);

                var box = document.getElementById('ringkasan-waktu-box');
                var strong = box.querySelector('strong');
                strong.style.color = state.slot ? '' : 'var(--bq-red)';

                var mobTotal = document.getElementById('mob-ringkasan-total');
                var mobMeta = document.getElementById('mob-ringkasan-meta');
                if (mobTotal) {
                    mobTotal.textContent = totalFormatted;
                }
                if (mobMeta) {
                    if (state.layananNama && state.capsterNama && state.slot) {
                        mobMeta.textContent = state.capsterNama + ' • ' + String(parseInt(state.slot, 10)).padStart(2, '0') + ':00 WIB';
                    } else if (state.layananNama && state.capsterNama) {
                        mobMeta.textContent = state.layananNama + ' • ' + state.capsterNama;
                    } else if (state.layananNama) {
                        mobMeta.textContent = state.layananNama;
                    } else {
                        mobMeta.textContent = 'Pilih layanan dulu';
                    }
                }

                updateStepper();
                updateMobileActionBtn();
            }

            function updateStepper() {
                var selesai = [
                    !!state.layanan,
                    !!state.capster,
                    !!state.tanggal && !!state.slot,
                    false
                ];

                for (var i = 1; i <= 4; i++) {
                    var step = document.querySelector('[data-step="' + i + '"]');
                    if (!step) {
                        continue;
                    }
                    step.classList.remove('is-active', 'is-done');
                    if (selesai[i - 1]) {
                        step.classList.add('is-done');
                    }
                }

                var aktif = 1;
                if (isMobileScreen()) {
                    aktif = state.mobView;
                } else {
                    if (state.layanan) { aktif = 2; }
                    if (state.layanan && state.capster) { aktif = 3; }
                    if (state.layanan && state.capster && state.slot) { aktif = 4; }
                }

                var current = document.querySelector('[data-step="' + aktif + '"]');
                if (current) {
                    current.classList.add('is-active');
                    current.classList.remove('is-done');
                }
            }

            function perbaruiStatusCapsterByTanggal(tanggalStr) {
                var hariIni = tanggalInput.dataset.min;
                document.querySelectorAll('[data-capster]').forEach(function (btn) {
                    var liburDates = [];
                    try {
                        liburDates = JSON.parse(btn.getAttribute('data-libur-dates') || '[]');
                    } catch (e) {
                        liburDates = [];
                    }

                    var isLibur = !!tanggalStr && liburDates.indexOf(tanggalStr) !== -1;
                    btn.setAttribute('data-libur', isLibur ? '1' : '0');
                    btn.disabled = isLibur;
                    btn.classList.toggle('is-off', isLibur);

                    var statusEl = btn.querySelector('.bq-capster-choice__status');
                    if (statusEl) {
                        if (isLibur) {
                            statusEl.textContent = (tanggalStr === hariIni) ? 'Libur hari ini' : 'Libur tanggal ini';
                        } else {
                            statusEl.textContent = 'Aktif';
                        }
                    }

                    if (isLibur && state.capster === btn.getAttribute('data-capster')) {
                        btn.classList.remove('is-selected');
                        state.capster = '';
                        state.capsterNama = '';
                        capsterInput.value = '';
                        state.slot = '';
                        slotInput.value = '';
                    }
                });
            }

            function pilihLayanan(id, autoAdvance) {
                var btn = document.querySelector('[data-layanan="' + id + '"]');
                if (!btn) {
                    return;
                }

                document.querySelectorAll('[data-layanan]').forEach(function (el) {
                    var isMatch = el === btn;
                    el.classList.toggle('is-selected', isMatch);
                    var txt = el.querySelector('.bq-srv-card__text');
                    if (txt) {
                        txt.textContent = isMatch ? 'Terpilih' : 'Pilih';
                    }
                });

                state.layanan = id;
                state.layananNama = btn.getAttribute('data-nama');
                state.harga = Number(btn.getAttribute('data-harga'));
                state.durasi = Number(btn.getAttribute('data-durasi'));
                layananInput.value = id;
                state.slot = '';
                slotInput.value = '';

                updateSummary();
                muatSlot(false);

                if (autoAdvance && isMobileScreen()) {
                    window.setTimeout(function () {
                        setMobileStep(2, true);
                    }, 180);
                }
            }

            function pilihCapster(id, autoAdvance) {
                var btn = document.querySelector('[data-capster="' + id + '"]');
                if (!btn || btn.getAttribute('data-libur') === '1') {
                    return;
                }

                document.querySelectorAll('[data-capster]').forEach(function (el) {
                    el.classList.remove('is-selected');
                });
                btn.classList.add('is-selected');

                state.capster = id;
                state.capsterNama = btn.getAttribute('data-nama');
                capsterInput.value = id;
                state.slot = '';
                slotInput.value = '';

                updateSummary();
                muatSlot(false);

                if (autoAdvance && isMobileScreen()) {
                    window.setTimeout(function () {
                        setMobileStep(3, true);
                    }, 180);
                }
            }

            function tandaiSlot(jam, autoAdvance) {
                document.querySelectorAll('.bq-slot').forEach(function (el) {
                    el.classList.toggle('is-selected', el.getAttribute('data-jam') === jam && !el.disabled);
                });
                state.slot = jam;
                slotInput.value = jam;
                updateSummary();

                if (autoAdvance && isMobileScreen()) {
                    window.setTimeout(function () {
                        setMobileStep(4, true);
                    }, 180);
                }
            }

            var permintaanTerakhir = 0;

            async function muatSlot(silent) {
                if (!state.layanan || !state.capster || !state.tanggal) {
                    if (!silent) {
                        slotContainer.innerHTML = '<span class="bq-slot-note" style="grid-column: 1 / -1; color: var(--bq-muted); margin: 0;">Pilih layanan, capster, dan tanggal terlebih dahulu untuk melihat slot jam kosong.</span>';
                    }
                    return;
                }

                var permintaan = ++permintaanTerakhir;

                if (!silent) {
                    slotContainer.innerHTML = '<span class="bq-slot-note" style="grid-column: 1 / -1; color: var(--bq-muted); margin: 0;">Memuat ketersediaan slot…</span>';
                }

                try {
                    var params = new URLSearchParams({
                        layanan_id: state.layanan,
                        capster_id: state.capster,
                        tanggal: state.tanggal
                    });

                    var res = await fetch(slotUrl + '?' + params.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    var json = await res.json();

                    if (permintaan !== permintaanTerakhir) {
                        return;
                    }

                    if (json.libur) {
                        slotInput.value = '';
                        state.slot = '';
                        slotContainer.innerHTML = '';
                        var note = document.createElement('p');
                        note.className = 'bq-slot-note';
                        note.style.gridColumn = '1 / -1';
                        note.textContent = json.keterangan || 'Capster tidak tersedia pada tanggal tersebut.';
                        slotContainer.appendChild(note);
                        updateSummary();
                        return;
                    }

                    slotContainer.innerHTML = '';
                    var masihAda = false;

                    (json.slots || []).forEach(function (slot) {
                        var btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'bq-slot';
                        btn.setAttribute('data-jam', slot.jam);
                        btn.disabled = !slot.tersedia;

                        if (slot.tersedia) {
                            btn.textContent = slot.label;
                        } else {
                            btn.textContent = slot.label + (slot.status_label || ' (Penuh)');
                        }

                        if (slot.tersedia && slot.jam === state.slot) {
                            btn.classList.add('is-selected');
                            masihAda = true;
                        }

                        if (slot.tersedia) {
                            btn.addEventListener('click', function () {
                                tandaiSlot(slot.jam, true);
                            });
                        }

                        slotContainer.appendChild(btn);
                    });

                    if (state.slot && !masihAda) {
                        state.slot = '';
                        slotInput.value = '';
                    }

                    if (!(json.slots || []).length) {
                        var kosong = document.createElement('p');
                        kosong.className = 'bq-slot-note';
                        kosong.style.gridColumn = '1 / -1';
                        kosong.textContent = 'Tidak ada slot yang bisa dipesan untuk kombinasi ini.';
                        slotContainer.appendChild(kosong);
                    }

                    updateSummary();
                } catch (error) {
                    if (!silent) {
                        slotContainer.innerHTML = '<span class="bq-slot-note" style="grid-column: 1 / -1;">Gagal memuat slot jam. Coba muat ulang halaman.</span>';
                    }
                }
            }

            var monthPortalEl = null;

            function tutupPortalBulan() {
                if (monthPortalEl) {
                    monthPortalEl.classList.remove('is-open');
                }
            }

            function pasangCustomDropdownBulan(fp) {
                var currentMonthEl = fp.calendarContainer.querySelector('.flatpickr-current-month');
                if (!currentMonthEl || currentMonthEl.querySelector('.bq-fp-month-btn')) {
                    return;
                }

                if (!monthPortalEl) {
                    monthPortalEl = document.createElement('div');
                    monthPortalEl.className = 'bq-fp-month-portal';
                    document.body.appendChild(monthPortalEl);

                    monthPortalEl.addEventListener('mousedown', function (e) { e.stopPropagation(); });
                    monthPortalEl.addEventListener('click', function (e) { e.stopPropagation(); });
                }

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'bq-fp-month-btn';
                btn.innerHTML =
                    '<span class="bq-fp-month-text">' + bulanPanjang[fp.currentMonth] + '</span>' +
                    '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" ' +
                    'stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' +
                    '<polyline points="6 9 12 15 18 9"></polyline></svg>';

                function renderBulan() {
                    btn.querySelector('.bq-fp-month-text').textContent = bulanPanjang[fp.currentMonth];
                    monthPortalEl.innerHTML = '';
                    bulanPanjang.forEach(function (namaBln, idx) {
                        var item = document.createElement('div');
                        item.className = 'bq-fp-month-item' + (idx === fp.currentMonth ? ' is-active' : '');
                        item.textContent = namaBln;

                        item.addEventListener('mousedown', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            fp.changeMonth(idx, false);
                            tutupPortalBulan();
                            renderBulan();
                        });

                        monthPortalEl.appendChild(item);
                    });
                }

                btn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                });

                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var willOpen = !monthPortalEl.classList.contains('is-open');
                    tutupPortalBulan();

                    if (willOpen) {
                        renderBulan();
                        var rect = btn.getBoundingClientRect();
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
            window.addEventListener('resize', function () {
                tutupPortalBulan();
                updateStepper();
            });

            document.querySelectorAll('#bq-stepper [data-step]').forEach(function (stepEl) {
                stepEl.addEventListener('click', function () {
                    if (!isMobileScreen()) {
                        return;
                    }
                    setMobileStep(Number(stepEl.getAttribute('data-step')), true);
                });
            });

            document.querySelectorAll('[data-go-step]').forEach(function (backBtn) {
                backBtn.addEventListener('click', function () {
                    setMobileStep(Number(backBtn.getAttribute('data-go-step')), true);
                });
            });

            document.querySelectorAll('[data-layanan]').forEach(function (el) {
                el.addEventListener('click', function () {
                    pilihLayanan(el.getAttribute('data-layanan'), true);
                });
            });

            document.querySelectorAll('[data-capster]').forEach(function (el) {
                el.addEventListener('click', function () {
                    pilihCapster(el.getAttribute('data-capster'), true);
                });
            });

            flatpickr(tanggalInput, {
                locale: 'id',
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'l, d M Y',
                minDate: tanggalInput.dataset.min,
                maxDate: tanggalInput.dataset.max,
                defaultDate: tanggalInput.value,
                disableMobile: true,
                onReady: function (selectedDates, dateStr, instance) {
                    if (instance.altInput) {
                        instance.altInput.classList.add('bq-date-display');
                    }
                    pasangCustomDropdownBulan(instance);
                },
                onMonthChange: function (selectedDates, dateStr, instance) {
                    if (instance._syncCustomMonth) {
                        instance._syncCustomMonth();
                    }
                },
                onClose: function () {
                    tutupPortalBulan();
                },
                onChange: function (selectedDates, dateStr) {
                    state.tanggal = dateStr;
                    state.slot = '';
                    slotInput.value = '';
                    perbaruiStatusCapsterByTanggal(dateStr);
                    updateSummary();
                    muatSlot(false);
                }
            });

            window.setInterval(function () {
                if (state.layanan && state.capster && state.tanggal) {
                    muatSlot(true);
                }
            }, 6000);

            var dialog = document.getElementById('dialog-konfirmasi');
            var cekData = document.getElementById('cek-data-benar');
            var btnFinal = document.getElementById('btn-submit-final');

            function bukaKonfirmasi() {
                if (!state.layanan) {
                    window.bqToast('Pilih layanan terlebih dahulu.');
                    setMobileStep(1, true);
                    return;
                }
                if (!state.capster) {
                    window.bqToast('Pilih capster terlebih dahulu.');
                    setMobileStep(2, true);
                    return;
                }
                if (!state.tanggal) {
                    window.bqToast('Pilih tanggal kedatangan.');
                    setMobileStep(3, true);
                    return;
                }
                if (!state.slot) {
                    window.bqToast('Pilih salah satu slot jam yang tersedia.');
                    setMobileStep(3, true);
                    return;
                }
                if (!namaInput.value.trim() || !/^[a-zA-Z\s\.'-]+$/.test(namaInput.value.trim())) {
                    window.bqToast('Isi nama lengkap dengan huruf.');
                    setMobileStep(4, true);
                    namaInput.focus();
                    return;
                }
                if (!/^08[0-9]{7,13}$/.test(hpInput.value.trim())) {
                    window.bqToast('Nomor WhatsApp harus diawali 08 dan berisi 9–15 digit.');
                    setMobileStep(4, true);
                    hpInput.focus();
                    return;
                }

                document.getElementById('konf-nama').textContent = namaInput.value.trim();
                document.getElementById('konf-hp').textContent = hpInput.value.trim();
                document.getElementById('konf-layanan').textContent = state.layananNama;
                document.getElementById('konf-capster').textContent = state.capsterNama;
                document.getElementById('konf-tanggal').textContent = formatTanggal(state.tanggal);
                document.getElementById('konf-waktu').textContent = formatJam(state.slot, state.durasi);
                document.getElementById('konf-total').textContent = rupiah.format(state.harga);

                cekData.checked = false;
                btnFinal.disabled = true;

                dialog.showModal();
            }

            document.getElementById('btn-open-confirm').addEventListener('click', bukaKonfirmasi);

            if (btnMobileAction) {
                btnMobileAction.addEventListener('click', function () {
                    if (state.mobView < 4) {
                        setMobileStep(state.mobView + 1, true);
                    } else {
                        bukaKonfirmasi();
                    }
                });
            }

            cekData.addEventListener('change', function () {
                btnFinal.disabled = !cekData.checked;
            });

            btnFinal.addEventListener('click', function () {
                btnFinal.disabled = true;
                btnFinal.textContent = 'Memproses…';
                form.submit();
            });

            var oldSlot = slotInput.value || '';

            perbaruiStatusCapsterByTanggal(state.tanggal);

            if (state.layanan) {
                pilihLayanan(state.layanan, false);
            }
            if (state.capster) {
                pilihCapster(state.capster, false);
            }
            if (oldSlot) {
                state.slot = oldSlot;
                slotInput.value = oldSlot;
            }

            var url = new URL(window.location.href);
            var preLayanan = url.searchParams.get('layanan');
            var preCapster = url.searchParams.get('capster');
            if (preLayanan && !state.layanan) {
                pilihLayanan(preLayanan, false);
            }
            if (preCapster && !state.capster) {
                pilihCapster(preCapster, false);
            }

            var initialStep = 1;
            if (state.layanan && state.capster && state.slot) {
                initialStep = 4;
            } else if (state.layanan && state.capster) {
                initialStep = 3;
            } else if (state.layanan) {
                initialStep = 2;
            }
            setMobileStep(initialStep, false);
            updateSummary();
        })();
    </script>
@endpush