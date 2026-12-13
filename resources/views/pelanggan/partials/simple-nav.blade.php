@php
    $bqBack = $backUrl ?? route('booking.index');
@endphp

<header class="bq-simple-nav">
    <div class="bq-container bq-simple-nav__inner">
        <a class="bq-brand" href="{{ route('booking.index') }}" aria-label="Barber'Q — Beranda">
            <img src="{{ asset('images/barberq/logo-mark.png') }}" alt="">
            <span>Barber'Q</span>
        </a>

        <a class="bq-back-link" href="{{ $bqBack }}">
            <span aria-hidden="true">&larr;</span>
            <span>{{ $backLabel ?? 'Kembali' }}</span>
        </a>
    </div>
</header>
