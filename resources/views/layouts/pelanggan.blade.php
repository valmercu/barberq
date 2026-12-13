<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Barber'Q — Booking Online Barbershop")</title>
    <meta name="description" content="@yield('description', "Barber'Q — barbershop modern dengan booking online. Pilih layanan, capster, dan jadwal tanpa antre.")">
    <link rel="icon" type="image/png" href="{{ asset('images/barberq/logo-putih.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Press+Start+2P&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/barberq.css') }}">
</head>

<body class="bq-body">
    @yield('content')

    <div class="bq-toast" id="bq-toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/barberq.js') }}"></script>
    @stack('scripts')
</body>

</html>
