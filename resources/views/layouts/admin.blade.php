<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Dashboard Admin — Barber'Q")</title>
    <link rel="icon" type="image/png" href="{{ asset('images/barberq/logo-putih.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700&family=Inter:wght@400;500;600;700;800;900&family=Press+Start+2P&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminq.css') }}?v=2">
    @stack('styles')
</head>

<body class="bq-body">
    <div class="bq-shell">
        <aside class="bq-sidebar" id="bq-sidebar">
            <div class="bq-brand">
                <img src="{{ asset('images/barberq/admin/logo.png') }}" alt="Barber'Q" class="bq-brand__mark">
                <div class="bq-brand__copy">
                    <span class="bq-brand__name">Barber'Q</span>
                    <span class="bq-brand__tag">Panel Admin</span>
                </div>
            </div>

            <nav class="bq-nav" aria-label="Navigasi admin">
                <p class="bq-nav__label">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}"
                    class="bq-nav__item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    @include('admin.partials.icon', ['name' => 'orders'])
                    <span>Kelola Pesanan</span>
                </a>
                <a href="{{ route('admin.capster') }}"
                    class="bq-nav__item {{ request()->routeIs('admin.capster') ? 'is-active' : '' }}"
                    @if (request()->routeIs('admin.capster')) aria-current="page" @endif>
                    @include('admin.partials.icon', ['name' => 'capster'])
                    <span>Data Capster</span>
                </a>
                <a href="{{ route('admin.layanan') }}"
                    class="bq-nav__item {{ request()->routeIs('admin.layanan') ? 'is-active' : '' }}"
                    @if (request()->routeIs('admin.layanan')) aria-current="page" @endif>
                    @include('admin.partials.icon', ['name' => 'service'])
                    <span>Layanan &amp; Harga</span>
                </a>
                <a href="{{ route('admin.jadwal') }}"
                    class="bq-nav__item {{ request()->routeIs('admin.jadwal') ? 'is-active' : '' }}"
                    @if (request()->routeIs('admin.jadwal')) aria-current="page" @endif>
                    @include('admin.partials.icon', ['name' => 'schedule'])
                    <span>Jadwal Capster</span>
                </a>
                <a href="{{ route('admin.riwayat') }}"
                    class="bq-nav__item {{ request()->routeIs('admin.riwayat') ? 'is-active' : '' }}"
                    @if (request()->routeIs('admin.riwayat')) aria-current="page" @endif>
                    @include('admin.partials.icon', ['name' => 'history'])
                    <span>Riwayat Booking</span>
                </a>
            </nav>

            <div class="bq-sidebar__foot">
                <p class="bq-nav__label">Lainnya</p>
                <a href="{{ route('booking.index') }}" target="_blank" rel="noopener"
                    class="bq-nav__item bq-nav__item--muted">
                    @include('admin.partials.icon', ['name' => 'customer'])
                    <span>Lihat Web Pelanggan</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bq-nav__item bq-nav__item--logout">
                        @include('admin.partials.icon', ['name' => 'logout'])
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="bq-main">
            <header class="bq-topbar">
                <button type="button" class="bq-burger" id="bq-burger" aria-label="Buka menu">
                    <span></span><span></span><span></span>
                </button>

                <div class="bq-topbar__copy">
                    <h1 class="bq-title">@yield('page-title', 'Kelola Pesanan')</h1>
                    <p class="bq-subtitle">@yield('page-subtitle', 'Kelola antrean booking harian, konfirmasi, dan status pesanan pelanggan.')</p>
                </div>

                <div class="bq-topbar__aside">
                    <img src="{{ asset('images/barberq/admin/doodle.png') }}" alt="" class="bq-doodle">
                    @hasSection('page-actions')
                        <div class="bq-topbar__actions">
                            @yield('page-actions')
                        </div>
                    @endif
                    <span class="bq-datepill">
                        {{ now()->locale('id')->translatedFormat('l, d M Y') }} &middot; {{ now()->format('H.i') }} WIB
                    </span>
                </div>
            </header>

            <main class="bq-content">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')

    <div class="bq-scrim" id="bq-scrim"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const burger = document.getElementById('bq-burger');
            const sidebar = document.getElementById('bq-sidebar');
            const scrim = document.getElementById('bq-scrim');

            function closeSidebar() {
                document.body.classList.remove('bq-nav-open');
            }

            if (burger) {
                burger.addEventListener('click', function () {
                    document.body.classList.toggle('bq-nav-open');
                });
            }
            if (scrim) scrim.addEventListener('click', closeSidebar);
            document.querySelectorAll('.bq-sidebar a, .bq-sidebar button').forEach(function (el) {
                el.addEventListener('click', closeSidebar);
            });
        })();
    </script>
    @stack('scripts')
    <script>
    (function () {
        // Cari elemen badge yang menampilkan teks "... WIB" di header admin
        const clockEl = Array.from(document.querySelectorAll('span, div, p, small'))
            .find(el => el.children.length === 0 && /\d{2}[.:]\d{2}\s*WIB\s*$/i.test(el.textContent.trim()));

        if (!clockEl) return;

        const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanList = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function updateWaktuWIB() {
            // Konversi waktu saat ini ke Asia/Jakarta (WIB)
            const nowWib = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
            const hari = hariList[nowWib.getDay()];
            const tanggal = nowWib.getDate();
            const bulan = bulanList[nowWib.getMonth()];
            const tahun = nowWib.getFullYear();
            const jam = String(nowWib.getHours()).padStart(2, '0');
            const menit = String(nowWib.getMinutes()).padStart(2, '0');

            clockEl.textContent = `${hari}, ${tanggal} ${bulan} ${tahun} · ${jam}.${menit} WIB`;
        }

        updateWaktuWIB();
        setInterval(updateWaktuWIB, 1000);
    })();
</script>
</body>

</html>
