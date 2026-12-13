@php
    $waRaw = env('BARBERSHOP_WA', '085172147301');
    $waWa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $waRaw));
    $waTampil = preg_replace('/(\d{4})(\d{4})(\d+)/', '$1-$2-$3', $waRaw);
@endphp

<footer class="bq-footer">
    <div class="bq-container">
        <div class="bq-footer__grid">
            <div class="bq-footer__brand">
                <img src="{{ asset('images/barberq/logo-full.png') }}" alt="Barber'Q">
                <p>Barbershop modern dengan sentuhan klasik. Booking online, tanpa antre, hasil rapi setiap
                    saat.</p>
            </div>

            <div>
                <h3>Navigasi</h3>
                <ul>
                    <li><a href="{{ route('booking.index') }}#layanan">Layanan</a></li>
                    <li><a href="{{ route('booking.index') }}#capster">Capster</a></li>
                    <li><a href="{{ route('booking.reservasi') }}">Booking</a></li>
                    <li><a href="{{ route('booking.cek') }}">Cek &amp; Batal Booking</a></li>
                </ul>
            </div>

            <div>
                <h3>Layanan</h3>
                <ul>
                    <li>Gentleman Haircut</li>
                    <li>Haircut + Wash</li>
                    <li>Hair Perming</li>
                    <li>Full Coloring</li>
                    <li>Hair Treatment</li>
                </ul>
            </div>

            <div>
                <h3>Jam Buka</h3>
                <ul>
                    <li class="bq-footer__open">Buka setiap hari</li>
                    <li>09:00 &ndash; 21:00 WIB</li>
                    <li>
                        <a href="https://wa.me/{{ $waWa }}" target="_blank" rel="noopener noreferrer">
                            WA {{ $waTampil }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="bq-footer__bottom">
            <span>&copy; {{ date('Y') }} Barber'Q. Semua hak dilindungi.</span>
            <span>Dibuat untuk pengalaman cukur yang lebih rapi.</span>
        </div>
    </div>
</footer>
