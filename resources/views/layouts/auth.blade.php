<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Admin — Barber'Q")</title>
    <link rel="icon" type="image/png" href="{{ asset('images/barberq/logo-putih.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Press+Start+2P&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminq.css') }}?v=2">
</head>

<body class="bq-auth">
    <div class="bq-auth__shell">
        <aside class="bq-auth__aside">
            <a href="{{ route('login') }}" class="bq-auth__mark">
                <img src="{{ asset('images/barberq/admin/logo.png') }}" alt="">
                <span>Barber'Q Admin</span>
            </a>

            <div class="bq-auth__emblem">
                <img src="{{ asset('images/barberq/logo-full.png') }}" alt="Barber'Q">
            </div>

            <p class="bq-auth__pitch">
                Kelola antrean booking harian, jadwal capster aktif, dan konfirmasi pelanggan dalam satu portal.
            </p>
        </aside>

        <section class="bq-auth__pane">
            <div class="bq-auth__mobilebrand">
                <img src="{{ asset('images/barberq/admin/logo.png') }}" alt="">
                <span>Barber'Q Admin</span>
            </div>

            <nav class="bq-auth__tabs" aria-label="Pilih halaman admin">
                <a href="{{ route('login') }}"
                    class="bq-auth__tab {{ request()->routeIs('login') ? 'is-active' : '' }}"
                    @if (request()->routeIs('login')) aria-current="page" @endif>
                    Login Admin
                </a>
                <a href="{{ route('register') }}"
                    class="bq-auth__tab {{ request()->routeIs('register') ? 'is-active' : '' }}"
                    @if (request()->routeIs('register')) aria-current="page" @endif>
                    Registrasi Admin
                </a>
            </nav>

            @if (session('success'))
                <div class="bq-auth__alert bq-auth__alert--ok" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bq-auth__alert bq-auth__alert--error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('auth')

            <div class="bq-auth__foot">
                @yield('auth-foot')
            </div>
        </section>
    </div>

    <script>
        const eyeOpenSvg = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>`;

        const eyeSlashSvg = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>`;

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? eyeSlashSvg : eyeOpenSvg;
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        }
    </script>
</body>

</html>
