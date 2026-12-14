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

    <style>
        /* Custom Dropdown Tema Barber'Q (Anti-terpotong card & presisi di dalam modal) */
        .bq-select-wrap {
            position: relative;
            width: 100%;
        }

        .bq-select-wrap.is-sm {
            width: auto;
            min-width: 112px;
            display: inline-block;
        }

        .bq-select-native {
            position: absolute !important;
            opacity: 0 !important;
            pointer-events: none !important;
            width: 1px !important;
            height: 1px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .bq-select-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #fbf8f1;
            border: 1.5px solid #dfd3be;
            border-radius: 12px;
            padding: 10px 14px;
            color: #2b2118;
            font-size: 0.94rem;
            font-weight: 600;
            line-height: 1.4;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        .bq-select-wrap.is-sm .bq-select-trigger {
            padding: 7px 13px;
            font-size: 0.88rem;
            border-radius: 11px;
        }

        /* Di dalam modal, sejajarkan tinggi & lebar dropdown kecil (seperti Durasi) dengan input sebelahnya */
        .modal .bq-select-wrap.is-sm {
            min-width: 124px;
        }

        .modal .bq-select-wrap.is-sm .bq-select-trigger {
            padding: 9px 14px;
            font-size: 0.94rem;
            border-radius: 12px;
        }

        .bq-select-trigger:hover {
            border-color: #c5b496;
            background: #f7f2e7;
        }

        .bq-select-wrap.is-open .bq-select-trigger,
        .bq-select-trigger:focus {
            outline: none;
            border-color: #246c3f;
            box-shadow: 0 0 0 3px rgba(36, 108, 63, 0.14);
            background: #fffdf9;
        }

        .bq-select-trigger.is-placeholder {
            color: #7c6f60;
            font-weight: 500;
        }

        .bq-select-chevron {
            flex-shrink: 0;
            color: #5c4e3e;
            transition: transform 0.2s ease;
            display: inline-flex;
        }

        .bq-select-wrap.is-open .bq-select-chevron {
            transform: rotate(180deg);
            color: #246c3f;
        }

        /* Menu Portal di Body agar tidak terpotong card maupun modal */
        .bq-select-menu-portal {
            position: fixed;
            min-width: 140px;
            max-height: 250px;
            overflow-y: auto;
            background: #fdfbf7;
            border: 1.5px solid #e2d5c1;
            border-radius: 14px;
            box-shadow: 0 14px 32px rgba(43, 33, 24, 0.2);
            padding: 5px;
            z-index: 10050;
            display: none;
        }

        .bq-select-menu-portal.is-open {
            display: block;
            animation: bqDropFade 0.14s ease-out;
        }

        @keyframes bqDropFade {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bq-select-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 13px;
            border-radius: 10px;
            color: #2b2118;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.15s, color 0.15s;
        }

        .bq-select-option:hover {
            background: #efe5d4;
            color: #2b2118;
        }

        .bq-select-option.is-selected {
            background: #246c3f;
            color: #ffffff;
            font-weight: 600;
        }

        .bq-select-option.is-disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .bq-select-check {
            font-size: 0.85rem;
            opacity: 0;
            flex-shrink: 0;
        }

        .bq-select-option.is-selected .bq-select-check {
            opacity: 1;
        }
    </style>

    <script>
        (function () {
            const activePortals = [];

            function closeAllBqSelects() {
                activePortals.forEach(({ wrap, menu }) => {
                    wrap.classList.remove('is-open');
                    menu.classList.remove('is-open');
                });
            }

            function positionMenu(trigger, menu) {
                const rect = trigger.getBoundingClientRect();
                const menuWidth = Math.max(rect.width, 145);
                menu.style.width = menuWidth + 'px';

                menu.style.visibility = 'hidden';
                menu.classList.add('is-open');
                const menuHeight = menu.offsetHeight || 140;
                menu.style.visibility = '';

                // Cek batas bawah layar atau batas bawah modal jika berada di dalam modal
                const modalContent = trigger.closest('.modal-content');
                const bottomBoundary = modalContent
                    ? modalContent.getBoundingClientRect().bottom - 12
                    : window.innerHeight - 12;

                const spaceBelow = bottomBoundary - rect.bottom;
                const openUpward = spaceBelow < menuHeight + 8 && rect.top > menuHeight + 16;

                let left = rect.left;
                if (left + menuWidth > window.innerWidth - 12) {
                    left = Math.max(12, window.innerWidth - menuWidth - 12);
                }

                menu.style.left = left + 'px';
                if (openUpward) {
                    menu.style.top = (rect.top - menuHeight - 6) + 'px';
                } else {
                    menu.style.top = (rect.bottom + 6) + 'px';
                }
            }

            function upgradeSelect(selectEl) {
                if (!selectEl || selectEl.dataset.bqUpgraded === '1') return;
                selectEl.dataset.bqUpgraded = '1';

                const isSm = selectEl.classList.contains('form-select-sm');
                const wrap = document.createElement('div');
                wrap.className = 'bq-select-wrap' + (isSm ? ' is-sm' : '');

                selectEl.parentNode.insertBefore(wrap, selectEl);
                wrap.appendChild(selectEl);
                selectEl.classList.add('bq-select-native');

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'bq-select-trigger';
                trigger.innerHTML = `
                    <span class="bq-select-label text-truncate"></span>
                    <span class="bq-select-chevron" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                `;

                const menu = document.createElement('div');
                menu.className = 'bq-select-menu-portal';
                document.body.appendChild(menu);

                wrap.appendChild(trigger);
                activePortals.push({ wrap, trigger, menu });

                const labelSpan = trigger.querySelector('.bq-select-label');

                function renderOptions() {
                    menu.innerHTML = '';
                    const opts = Array.from(selectEl.options);
                    const selectedOpt = opts.find(o => o.selected) || opts[0];

                    if (selectedOpt) {
                        labelSpan.textContent = selectedOpt.textContent.trim();
                        trigger.classList.toggle('is-placeholder', selectedOpt.value === '');
                    }

                    opts.forEach(opt => {
                        const item = document.createElement('div');
                        item.className = 'bq-select-option' +
                            (opt.selected ? ' is-selected' : '') +
                            (opt.disabled ? ' is-disabled' : '');
                        item.innerHTML = `
                            <span>${opt.textContent.trim()}</span>
                            <span class="bq-select-check">✓</span>
                        `;

                        item.addEventListener('click', (e) => {
                            e.stopPropagation();
                            if (opt.disabled) return;
                            selectEl.value = opt.value;
                            closeAllBqSelects();
                            renderOptions();
                            selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                        });

                        menu.appendChild(item);
                    });
                }

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = !wrap.classList.contains('is-open');
                    closeAllBqSelects();
                    if (willOpen) {
                        renderOptions();
                        wrap.classList.add('is-open');
                        positionMenu(trigger, menu);
                    }
                });

                selectEl.addEventListener('change', renderOptions);

                const obs = new MutationObserver(renderOptions);
                obs.observe(selectEl, { childList: true, subtree: true, attributes: true });

                renderOptions();
            }

            function initAllCustomSelects() {
                document.querySelectorAll('select.form-select').forEach(upgradeSelect);
            }

            document.addEventListener('click', closeAllBqSelects);
            window.addEventListener('resize', closeAllBqSelects);
            window.addEventListener('scroll', closeAllBqSelects, true);

            // Tutup menu jika modal ditutup
            document.addEventListener('hidden.bs.modal', closeAllBqSelects);

            document.addEventListener('DOMContentLoaded', initAllCustomSelects);
            window.refreshBqSelects = initAllCustomSelects;
        })();
    </script>
</body>

</html>