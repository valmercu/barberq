<header class="bq-nav" id="bq-nav">
    <div class="bq-container bq-nav__inner">
        <a class="bq-brand" href="{{ route('booking.index') }}" aria-label="Barber'Q — Beranda">
            <img src="{{ asset('images/barberq/logo-mark.png') }}" alt="">
            <span>Barber'Q</span>
        </a>

        <nav class="bq-nav__links" id="bq-nav-links" aria-label="Navigasi utama">
            <a href="{{ route('booking.index') }}">Beranda</a>
            <a href="{{ route('booking.index') }}#layanan">Layanan</a>
            <a href="{{ route('booking.index') }}#capster">Capster</a>
            <a href="{{ route('booking.cek') }}">Cek &amp; Batal Booking</a>
            <a class="bq-nav__mobile-link" href="{{ route('booking.reservasi') }}">Booking</a>
        </nav>

        <a class="bq-btn bq-btn--green bq-nav__cta" href="{{ route('booking.reservasi') }}">
            Booking Sekarang <span aria-hidden="true">&#8599;</span>
        </a>

        <button class="bq-nav__toggle" type="button" aria-label="Buka menu" aria-expanded="false"
            aria-controls="bq-nav-links" data-bq-nav-toggle>
            <span></span>
        </button>
    </div>
</header>
