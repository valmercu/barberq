@extends('layouts.pelanggan')

@section('title', "Barber'Q — Pilih Gaya, Tanpa Antre")
@section('description', "Barber'Q — barbershop modern dengan booking online. Pilih layanan, capster, dan jadwal tanpa antre. Buka setiap hari 09:00–21:00 WIB.")

@section('content')
    @include('pelanggan.partials.nav')

    <main>
        {{-- ============================ HERO ============================ --}}
        <section class="bq-hero">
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

                        <article class="bq-capster-card" tabindex="0" aria-label="Profil capster {{ $c->nama }}">
                            <div class="bq-capster-card__inner">
                                <div class="bq-capster-card__face bq-capster-card__face--front">
                                    <div class="bq-capster-card__media">
                                        <img src="{{ $fotoCapster }}" alt="Capster {{ $c->nama }}"
                                            style="object-fit: cover; object-position: center 15%;" loading="lazy">
                                        <span class="bq-capster-card__num"
                                            aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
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
                    <p class="bq-compare__hint">&larr; Gerakkan kursor ke kiri / kanan di atas gambar &rarr;</p>
                </div>
            </div>
        </section>

        {{-- ============================ CTA ============================ --}}
        <section class="bq-cta">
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

    @include('pelanggan.partials.footer')
@endsection