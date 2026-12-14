@extends('layouts.pelanggan')

@section('title', "Barber'Q — Pilih Gaya, Tanpa Antre")
@section('description', "Barber'Q — barbershop modern dengan booking online. Pilih layanan, capster, dan jadwal tanpa antre. Buka setiap hari 09:00–21:00 WIB.")

@section('content')
    <style>
        /* =========================================================
           BACKGROUND PATTERN ASLI BARBER'Q (SERAGAM ADMIN)
           ========================================================= */
        body,
        main {
            background-color: #f5ebd9 !important;
            background-image: url("{{ asset('images/barberq/admin/pattern.png') }}") !important;
            background-repeat: repeat !important;
            background-size: 360px auto !important;
        }

        /* Animasi label Sebelum/Sesudah (Desktop & Mobile) */
        .bq-compare__tag,
        .bq-compare__chip {
            transition: opacity 0.18s ease, transform 0.18s ease;
            will-change: opacity, transform;
        }

        /* Toggle Flip Kartu Capster + Hilangkan Sorotan Biru/Seleksi Teks di HP */
        .bq-capster-card {
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            user-select: none;
            outline: none;
        }

        .bq-capster-card *,
        .bq-service-card,
        .bq-service-card *,
        .bq-compare__frame,
        .bq-compare__frame * {
            -webkit-tap-highlight-color: transparent;
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            user-select: none;
        }

        .bq-capster-card:focus,
        .bq-capster-card:focus-visible {
            outline: none !important;
            box-shadow: none;
        }

        .bq-capster-card.is-flipped .bq-capster-card__inner {
            transform: rotateY(180deg) !important;
        }

        .bq-capster-card.is-unflipped .bq-capster-card__inner,
        .bq-capster-card.is-unflipped:hover .bq-capster-card__inner,
        .bq-capster-card.is-unflipped:focus .bq-capster-card__inner,
        .bq-capster-card.is-unflipped:focus-within .bq-capster-card__inner {
            transform: rotateY(0deg) !important;
        }

        /* Sembunyikan elemen khusus HP di layar Desktop */
        .bq-mob-flip-hint,
        .bq-mob-swipe-hint,
        .bq-mob-float-cta {
            display: none;
        }

        /* =========================================================
           ENHANCEMENT KHUSUS TAMPILAN HP (<= 768px)
           Tampilan Desktop (> 768px) tetap 100% menggunakan bawaan
           ========================================================= */
        @media (max-width: 768px) {
            html,
            body {
                max-width: 100%;
                overflow-x: clip;
            }

            main {
                overflow-x: clip;
                padding-bottom: 78px;
            }

            .bq-container {
                padding-inline: 16px !important;
            }

            .bq-section {
                padding-block: 44px !important;
            }

            .bq-section-head {
                margin-bottom: 22px !important;
                gap: 10px !important;
            }

            .bq-heading {
                font-size: 1.65rem !important;
                line-height: 1.18 !important;
            }

            .bq-lead {
                font-size: 0.9rem !important;
                line-height: 1.55 !important;
            }

            /* 1. HERO SECTION MOBILE */
            .bq-hero {
                padding-top: 22px !important;
                padding-bottom: 38px !important;
            }

            .bq-hero__inner {
                gap: 24px !important;
            }

            .bq-hero__title {
                font-size: clamp(2.05rem, 8.8vw, 2.55rem) !important;
                line-height: 1.1 !important;
                margin-bottom: 12px !important;
            }

            .bq-hero__desc {
                font-size: 0.92rem !important;
                line-height: 1.55 !important;
                margin-bottom: 18px !important;
            }

            .bq-hero__actions {
                width: 100%;
            }

            .bq-hero__actions .bq-btn {
                width: 100%;
                justify-content: center;
                min-height: 50px;
                border-radius: 14px;
                font-size: 0.96rem;
                box-shadow: 0 10px 22px rgba(43, 33, 24, 0.16);
            }

            .bq-hero__team {
                margin-top: 16px !important;
                padding: 10px 14px;
                border-radius: 14px;
                background: #fbf8f1;
                border: 1px solid #e6dccb;
                width: 100%;
            }

            .bq-hero__visual {
                width: 100%;
                max-width: 340px;
                margin-inline: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .bq-hero-frame {
                width: 100% !important;
                max-width: 300px !important;
                padding: 22px !important;
                border-radius: 22px !important;
            }

            .bq-hero-frame img {
                max-height: 175px;
                width: auto;
                margin-inline: auto;
            }

            .bq-open-badge {
                position: relative !important;
                inset: auto !important;
                transform: none !important;
                margin-top: -16px !important;
                z-index: 3;
                padding: 9px 16px !important;
                border-radius: 999px !important;
                box-shadow: 0 8px 20px rgba(43, 33, 24, 0.12) !important;
            }

            /* 2. LAYANAN — HORIZONTAL SWIPE CAROUSEL */
            .bq-mob-swipe-hint {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 0.75rem;
                font-weight: 700;
                color: #7c6f60;
                background: #f5efe4;
                padding: 5px 11px;
                border-radius: 999px;
                margin-bottom: 12px;
            }

            .bq-service-grid {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory;
                scroll-padding-inline: 16px;
                gap: 12px !important;
                margin-inline: -16px !important;
                padding: 4px 16px 14px !important;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }

            .bq-service-grid::-webkit-scrollbar {
                display: none;
            }

            .bq-service-card {
                flex: 0 0 80% !important;
                max-width: 300px !important;
                scroll-snap-align: start;
                padding: 18px !important;
                border-radius: 20px !important;
                box-shadow: 0 6px 18px rgba(43, 33, 24, 0.05);
            }

            .bq-service-card__title {
                font-size: 1.05rem !important;
            }

            .bq-service-card__desc {
                font-size: 0.84rem !important;
                line-height: 1.5 !important;
            }

            /* 3. CAPSTER — SWIPE CAROUSEL + TAP TO FLIP */
            .bq-capster-grid {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory;
                scroll-padding-inline: 16px;
                gap: 14px !important;
                margin-inline: -16px !important;
                padding: 4px 16px 16px !important;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }

            .bq-capster-grid::-webkit-scrollbar {
                display: none;
            }

            .bq-capster-card {
                flex: 0 0 82% !important;
                max-width: 310px !important;
                scroll-snap-align: start;
                min-height: 410px;
            }

            .bq-mob-flip-hint {
                position: absolute;
                bottom: 10px;
                right: 10px;
                z-index: 4;
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 4px 10px;
                border-radius: 999px;
                background: rgba(43, 33, 24, 0.78);
                backdrop-filter: blur(4px);
                color: #fdfbf7;
                font-size: 0.68rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                pointer-events: none;
            }

            /* 4. BEFORE / AFTER SLIDER MOBILE */
            .bq-compare__frame {
                border-radius: 20px !important;
                aspect-ratio: 4 / 3 !important;
                min-height: 250px;
                touch-action: pan-y;
            }

            .bq-compare__tag {
                top: 10px !important;
                padding: 4px 10px !important;
                font-size: 0.66rem !important;
            }

            .bq-compare__tag--before {
                left: 10px !important;
            }

            .bq-compare__tag--after {
                right: 10px !important;
            }

            .bq-compare__chip {
                bottom: 10px !important;
                padding: 5px 10px !important;
                font-size: 0.72rem !important;
                max-width: 44%;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .bq-compare__chip--before {
                left: 10px !important;
            }

            .bq-compare__chip--after {
                right: 10px !important;
            }

            .bq-compare__knob {
                width: 38px !important;
                height: 38px !important;
                font-size: 0.78rem !important;
            }

            .bq-compare__hint {
                font-size: 0.76rem !important;
                margin-top: 10px !important;
            }

            /* 5. CTA CARD MOBILE */
            .bq-cta {
                padding: 12px 16px 24px !important;
                background: transparent !important;
            }

            .bq-cta__inner {
                background: #efe5d4;
                border: 1.5px solid #dfd3be;
                border-radius: 22px;
                padding: 24px 18px !important;
                text-align: center;
                flex-direction: column !important;
                gap: 16px !important;
            }

            .bq-cta__title {
                font-size: 1.45rem !important;
            }

            .bq-cta__inner .bq-btn {
                width: 100%;
                justify-content: center;
                min-height: 48px;
                border-radius: 13px;
            }

            /* 6. STICKY FLOATING BOOKING BAR (KHUSUS HP) */
            .bq-mob-float-cta {
                position: fixed;
                left: 12px;
                right: 12px;
                bottom: calc(10px + env(safe-area-inset-bottom));
                z-index: 980;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 9px 10px 9px 14px;
                border-radius: 16px;
                background: rgba(43, 33, 24, 0.95);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                color: #fdfbf7;
                box-shadow: 0 10px 26px rgba(43, 33, 24, 0.28);
                transform: translateY(130%);
                opacity: 0;
                pointer-events: none;
                transition: transform 0.25s ease, opacity 0.25s ease;
            }

            .bq-mob-float-cta.is-visible {
                transform: translateY(0);
                opacity: 1;
                pointer-events: auto;
            }

            .bq-mob-float-cta__copy {
                display: flex;
                flex-direction: column;
                min-width: 0;
            }

            .bq-mob-float-cta__title {
                font-size: 0.84rem;
                font-weight: 800;
                color: #ffffff;
                line-height: 1.2;
            }

            .bq-mob-float-cta__sub {
                font-size: 0.7rem;
                color: #d6c8b4;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .bq-mob-float-cta__btn {
                flex-shrink: 0;
                padding: 10px 15px;
                border-radius: 12px;
                background: #246c3f;
                color: #ffffff;
                font-size: 0.82rem;
                font-weight: 800;
                text-decoration: none;
                white-space: nowrap;
            }
        }
    </style>

    @include('pelanggan.partials.nav')

    <main>
        {{-- ============================ HERO ============================ --}}
        <section class="bq-hero" id="hero-section">
            <div class="bq-container bq-hero__inner">
                <div class="bq-hero__copy">
                    <p class="bq-eyebrow">Barbershop Pilihan Pria</p>

                    <h1 class="bq-hero__title">
                        Pilih Gaya,<br>
                        <span class="is-green">Tanpa Antre</span>
                    </h1>

                    <p class="bq-hero__desc">
                        Tentukan layanan, pilih capster favorit, dan atur jadwal potongmu.
                        Semua bisa dilakukan dalam hitungan menit.
                    </p>

                    <div class="bq-hero__actions">
                        <a class="bq-btn bq-btn--dark" href="{{ route('booking.reservasi') }}">
                            Mulai Booking <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="bq-hero__team">
                        <div class="bq-avatars" aria-hidden="true">
                            @foreach ($capsters->take(3) as $c)
                                <span class="bq-avatar">{{ mb_substr($c->nama, 0, 1) }}</span>
                            @endforeach
                            @if ($capsters->count() > 3)
                                <span class="bq-avatar bq-avatar--more">+{{ $capsters->count() - 3 }}</span>
                            @endif
                        </div>
                        <div class="bq-team-copy">
                            <strong>{{ $capsters->count() }} Capster Profesional</strong>
                            <span>Siap melayani setiap hari</span>
                        </div>
                    </div>
                </div>

                <div class="bq-hero__visual" data-bq-tilt>
                    <div class="bq-hero-frame" data-bq-tilt-card>
                        <span class="bq-hero-frame__glint" aria-hidden="true"></span>
                        <span class="bq-corner bq-corner--tl" aria-hidden="true"></span>
                        <span class="bq-corner bq-corner--br" aria-hidden="true"></span>
                        <img src="{{ asset('images/barberq/logo-full.png') }}"
                            alt="Logo Barber'Q dengan gunting dan sisir klasik">
                    </div>

                    <div class="bq-open-badge">
                        <span class="bq-open-badge__dot" aria-hidden="true"></span>
                        <div>
                            <strong>BUKA SEKARANG</strong>
                            <span>09.00 &mdash; 21.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================== LAYANAN =========================== --}}
        <section class="bq-section bq-section--white" id="layanan">
            <div class="bq-container">
                <div class="bq-section-head">
                    <div class="bq-section-head__copy">
                        <p class="bq-eyebrow">Layanan Kami</p>
                        <h2 class="bq-heading">Pilih paket perawatan.</h2>
                    </div>
                    <div class="bq-section-head__aside">
                        <p class="bq-lead" style="margin-top: 0;">
                            Semua layanan sudah termasuk konsultasi gaya, cuci rambut, dan finishing. Harga
                            transparan tanpa biaya tersembunyi.
                        </p>
                        <a class="bq-arrow-link" href="{{ route('booking.reservasi') }}" style="margin-top: 14px;">
                            <span>Lihat semua jadwal</span><span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <span class="bq-mob-swipe-hint" aria-hidden="true">Geser paket &rarr;</span>

                <div class="bq-service-grid">
                    @forelse ($layanans as $l)
                        @php
                            $nama = $l->nama_layanan;
                            $kode = match (true) {
                                str_contains($nama, 'Coloring') => 'CLR',
                                str_contains($nama, 'Perming') => 'PRM',
                                str_contains($nama, 'Treatment') => 'TRT',
                                str_contains($nama, 'Wash') => 'WSH',
                                default => 'CUT',
                            };
                            $deskripsi = match (true) {
                                $l->durasi >= 3 => 'Paket lengkap: pewarnaan, potong, dan treatment rambut dalam satu sesi.',
                                $l->durasi === 2 => 'Potong presisi plus perawatan rambut agar tekstur tetap sehat dan rapi.',
                                default => 'Konsultasi gaya, potong presisi, cuci, dan finishing dengan pomade pilihan.',
                            };
                        @endphp

                        <article class="bq-service-card">
                            <span class="bq-service-card__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="bq-service-card__icon" aria-hidden="true">{{ $kode }}</span>

                            <h3 class="bq-service-card__title">{{ $l->nama_layanan }}</h3>
                            <p class="bq-service-card__desc">{{ $deskripsi }}</p>

                            <div class="bq-service-card__bottom">
                                <div class="bq-service-card__meta">
                                    <span class="bq-service-card__dur">&plusmn; {{ $l->durasi }} jam</span>
                                    <span class="bq-service-card__price">Rp {{ number_format($l->harga, 0, ',', '.') }}</span>
                                </div>
                                <a class="bq-arrow-link" href="{{ route('booking.reservasi', ['layanan' => $l->id]) }}">
                                    <span>Pilih layanan</span><span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <p class="bq-lead">Belum ada layanan yang tersedia saat ini.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ========================== CAPSTER =========================== --}}
        <section class="bq-section bq-section--surface" id="capster">
            <div class="bq-container">
                <div class="bq-section-head bq-section-hebq--center">
                    <p class="bq-eyebrow">Tim Capster</p>
                    <h2 class="bq-heading">Kenali tangan di balik kursi.</h2>
                    <p class="bq-lead">Pilih capster favoritmu saat booking &mdash; atau biarkan kami
                        merekomendasikan yang paling pas dengan gayamu.</p>
                </div>

                @php
                    $profil = [
                        [
                            'peran' => 'Spesialis Classic Cut',
                            'pengalaman' => '5 tahun pengalaman',
                            'keahlian' => ['Classic Cut', 'Pompadour', 'Shaving'],
                            'kutipan' => 'Rapi itu bukan pilihan, tapi kebiasaan.',
                            'foto' => 'capster-1.jpg',
                            'mc' => 'capster-1-mc.jpg',
                        ],
                        [
                            'peran' => 'Spesialis Modern Fade',
                            'pengalaman' => '4 tahun pengalaman',
                            'keahlian' => ['Skin Fade', 'French Crop', 'Two Block'],
                            'kutipan' => 'Fade halus, tanpa garis kasar.',
                            'foto' => 'capster-2.jpg',
                            'mc' => 'capster-2-mc.jpg',
                        ],
                        [
                            'peran' => 'Spesialis Styling',
                            'pengalaman' => '6 tahun pengalaman',
                            'keahlian' => ['Styling', 'Hair Coloring', 'Perm'],
                            'kutipan' => 'Gaya yang pas bikin kamu lebih percaya diri.',
                            'foto' => 'capster-3.jpg',
                            'mc' => 'capster-3-mc.jpg',
                        ],
                    ];
                @endphp

                <span class="bq-mob-swipe-hint" aria-hidden="true">Geser &amp; ketuk kartu capster &rarr;</span>

                <div class="bq-capster-grid">
                    @foreach ($capsters as $index => $c)
                        @php
                            $libur = $c->jadwalCapsters->first();
                            $sedangLibur = $libur && !$libur->is_aktif;
                            $p = $profil[$index % count($profil)];
                            $namaDepan = \Illuminate\Support\Str::of($c->nama)->explode(' ')->first();
                            $fotoCapster = $c->foto && file_exists(public_path($c->foto))
                                ? asset($c->foto)
                                : asset('images/barberq/' . $p['foto']);
                        @endphp

                        <article class="bq-capster-card" aria-label="Profil capster {{ $c->nama }}">
                            <div class="bq-capster-card__inner">
                                <div class="bq-capster-card__face bq-capster-card__face--front">
                                    <div class="bq-capster-card__media">
                                        <img src="{{ $fotoCapster }}" alt="Capster {{ $c->nama }}"
                                            style="object-fit: cover; object-position: center 15%;" loading="lazy">
                                        <span class="bq-capster-card__num"
                                            aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                        <span class="bq-mob-flip-hint" aria-hidden="true">Ketuk profil &#8635;</span>
                                    </div>

                                    <div class="bq-capster-card__body">
                                        <p class="bq-capster-card__eyebrow">CAPSTER PROFESIONAL</p>
                                        <h3 class="bq-capster-card__name">{{ $c->nama }}</h3>
                                        <p class="bq-capster-card__role">{{ $p['peran'] }}</p>
                                        <p class="bq-capster-card__exp">{{ $p['pengalaman'] }}</p>
                                        <div class="bq-capster-card__line" aria-hidden="true"></div>
                                        <div class="bq-capster-card__foot">
                                            <span class="bq-capster-card__status {{ $sedangLibur ? 'is-off' : '' }}">
                                                {{ $sedangLibur ? 'Libur hari ini' : 'Aktif hari ini' }}
                                            </span>
                                            <a class="bq-arrow-link"
                                                href="{{ route('booking.reservasi', ['capster' => $c->id]) }}">
                                                <span>Pilih {{ $namaDepan }}</span>
                                                <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="bq-capster-card__face bq-capster-card__face--back">
                                    <div class="bq-capster-card__mc"
                                        style="background-image: url('{{ asset('images/barberq/' . $p['mc']) }}');">
                                    </div>

                                    <div class="bq-capster-card__back-inner">
                                        <span class="bq-capster-card__num bq-capster-card__num--back"
                                            aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>

                                        <p class="bq-capster-card__back-eyebrow">DI BALIK KURSI</p>
                                        <h3 class="bq-capster-card__back-name">{{ $c->nama }}</h3>
                                        <p class="bq-capster-card__back-role">{{ $p['peran'] }} &middot;
                                            {{ $p['pengalaman'] }}
                                        </p>

                                        <div class="bq-capster-card__back-line" aria-hidden="true"></div>

                                        <p class="bq-capster-card__back-label">KEAHLIAN</p>
                                        <div class="bq-capster-card__chips">
                                            @foreach ($p['keahlian'] as $skill)
                                                <span class="bq-capster-card__chip">{{ $skill }}</span>
                                            @endforeach
                                        </div>

                                        <p class="bq-capster-card__quote">&ldquo;{{ $p['kutipan'] }}&rdquo;</p>

                                        <a class="bq-capster-card__back-btn"
                                            href="{{ route('booking.reservasi', ['capster' => $c->id]) }}">
                                            Booking dengan {{ $namaDepan }}
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =========================== HASIL =========================== --}}
        <section class="bq-section bq-section--white" id="hasil">
            <div class="bq-container">
                <div class="bq-section-head bq-section-hebq--center">
                    <p class="bq-eyebrow">Hasil Nyata</p>
                    <h2 class="bq-heading">Sebelum &amp; sesudah.</h2>
                    <p class="bq-lead">Geser pegangan di tengah untuk melihat perubahan setelah potong di
                        Barber&rsquo;Q.</p>
                </div>

                <div class="bq-compare">
                    <div class="bq-compare__frame" data-bq-compare role="slider" tabindex="0"
                        aria-label="Perbandingan sebelum dan sesudah potong rambut" aria-valuemin="2" aria-valuemax="98"
                        aria-valuenow="50" style="--bq-pos: 50%;">
                        <div class="bq-compare__after" aria-hidden="true"></div>
                        <div class="bq-compare__before" aria-hidden="true"></div>

                        <span class="bq-compare__tag bq-compare__tag--before">Sebelum</span>
                        <span class="bq-compare__tag bq-compare__tag--after">Sesudah</span>

                        <span class="bq-compare__chip bq-compare__chip--before">Rambut tak terurus</span>
                        <span class="bq-compare__chip bq-compare__chip--after">Modern Fade</span>

                        <span class="bq-compare__handle" aria-hidden="true">
                            <span class="bq-compare__knob">&lt;&nbsp;&gt;</span>
                        </span>
                    </div>
                    <p class="bq-compare__hint">&larr; Geser ke kiri / kanan di atas gambar &rarr;</p>
                </div>
            </div>
        </section>

        {{-- ============================ CTA ============================ --}}
        <section class="bq-cta" id="cta-section">
            <div class="bq-container bq-cta__inner">
                <div>
                    <p class="bq-eyebrow">Booking Online 24/7</p>
                    <h2 class="bq-cta__title">Siap tampil rapi hari ini?</h2>
                </div>
                <a class="bq-btn bq-btn--dark" href="{{ route('booking.reservasi') }}">
                    Mulai Booking <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>
    </main>

    {{-- Floating Quick-Booking Bar Khusus HP --}}
    <div class="bq-mob-float-cta" id="bq-mob-float-cta" role="region" aria-label="Pintasan booking cepat">
        <div class="bq-mob-float-cta__copy">
            <span class="bq-mob-float-cta__title">Barber&rsquo;Q Online</span>
            <span class="bq-mob-float-cta__sub">Buka 09:00 &ndash; 21:00 WIB &bull; Tanpa antre</span>
        </div>
        <a href="{{ route('booking.reservasi') }}" class="bq-mob-float-cta__btn">
            Booking &rarr;
        </a>
    </div>

    @include('pelanggan.partials.footer')
@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            // 1. Sinkronisasi label Sebelum / Sesudah pada slider perbandingan
            var compareFrames = document.querySelectorAll('[data-bq-compare]');
            compareFrames.forEach(function (frame) {
                var beforeEls = frame.querySelectorAll('.bq-compare__tag--before, .bq-compare__chip--before');
                var afterEls = frame.querySelectorAll('.bq-compare__tag--after, .bq-compare__chip--after');

                function syncLabels() {
                    var rawPos = frame.style.getPropertyValue('--bq-pos') || frame.getAttribute('aria-valuenow') || '50';
                    var pos = parseFloat(rawPos);
                    if (isNaN(pos)) {
                        pos = 50;
                    }

                    var beforeOpacity = pos <= 14 ? 0 : (pos >= 28 ? 1 : (pos - 14) / 14);
                    var afterOpacity = pos >= 86 ? 0 : (pos <= 72 ? 1 : (86 - pos) / 14);

                    beforeEls.forEach(function (el) {
                        el.style.opacity = beforeOpacity.toFixed(2);
                        el.style.transform = beforeOpacity < 1 ? 'translateY(4px)' : '';
                    });

                    afterEls.forEach(function (el) {
                        el.style.opacity = afterOpacity.toFixed(2);
                        el.style.transform = afterOpacity < 1 ? 'translateY(4px)' : '';
                    });
                }

                syncLabels();

                var observer = new MutationObserver(syncLabels);
                observer.observe(frame, {
                    attributes: true,
                    attributeFilter: ['style', 'aria-valuenow']
                });
            });

            // 2. Toggle Flip pada kartu Capster (Desktop & HP: klik pertama putar, klik lagi putar balik)
            document.querySelectorAll('.bq-capster-card').forEach(function (card) {
                var inner = card.querySelector('.bq-capster-card__inner');

                card.addEventListener('click', function (e) {
                    if (e.target.closest('a')) {
                        return;
                    }
                    e.stopImmediatePropagation();

                    if (window.getSelection) {
                        var sel = window.getSelection();
                        if (sel && sel.removeAllRanges) {
                            sel.removeAllRanges();
                        }
                    }

                    var isCurrentlyBack = card.classList.contains('is-flipped');
                    if (!isCurrentlyBack && inner) {
                        var transformVal = window.getComputedStyle(inner).transform;
                        if (transformVal && transformVal !== 'none') {
                            var vals = transformVal.replace(/^matrix3d\(|\)$/g, '').split(',');
                            if (vals.length === 16 && parseFloat(vals[0]) < 0) {
                                isCurrentlyBack = true;
                            }
                        }
                    }

                    if (isCurrentlyBack) {
                        card.classList.remove('is-flipped');
                        card.classList.add('is-unflipped');
                    } else {
                        card.classList.remove('is-unflipped');
                        card.classList.add('is-flipped');
                    }
                }, true);

                card.addEventListener('mouseleave', function () {
                    card.classList.remove('is-unflipped');
                    card.classList.remove('is-flipped');
                });
            });

            // 3. Tampilkan Sticky Quick-Booking Bar di HP saat melewati Hero
            var floatBar = document.getElementById('bq-mob-float-cta');
            var heroEl = document.getElementById('hero-section');
            var ctaEl = document.getElementById('cta-section');

            function updateMobileFloatBar() {
                if (!floatBar || window.innerWidth > 768) {
                    if (floatBar) {
                        floatBar.classList.remove('is-visible');
                    }
                    return;
                }

                var passedHero = heroEl ? heroEl.getBoundingClientRect().bottom < 80 : window.scrollY > 320;
                var reachedBottomCta = ctaEl ? ctaEl.getBoundingClientRect().top < (window.innerHeight - 60) : false;

                floatBar.classList.toggle('is-visible', passedHero && !reachedBottomCta);
            }

            window.addEventListener('scroll', updateMobileFloatBar, { passive: true });
            window.addEventListener('resize', updateMobileFloatBar);
            updateMobileFloatBar();
        })();
    </script>
@endpush