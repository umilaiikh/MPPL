<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#315b4c">

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <title>@yield('title', 'Ringkasan Operasional') · DesaWisata Digital</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">DW</span>
                <span>
                    <b>DesaWisata</b>
                    <small>SISTEM MANAJEMEN</small>
                </span>
            </a>

            <div class="nav-caption">MENU OPERASIONAL</div>

            <nav class="side-nav">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Ringkasan Operasional
                </a>

                @if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant'], true))
                    <a href="{{ route('homestays.index') }}" class="{{ request()->routeIs('homestays.*') ? 'active' : '' }}">
                        <i class="bi bi-buildings"></i>
                        Data Homestay
                    </a>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant', 'agent', 'finance'], true))
                    <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        Reservasi
                    </a>
                @endif

                <a href="{{ route('tariffs.index') }}" class="{{ request()->routeIs('tariffs.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Manajemen Tarif
                </a>

                @if(in_array(auth()->user()->role, ['admin', 'finance', 'owner'], true))
                    <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
                        <i class="bi bi-wallet2"></i>
                        Pembayaran
                    </a>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'quality'], true))
                    <a href="{{ route('quality.index') }}" class="{{ request()->routeIs('quality.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-check"></i>
                        Inspeksi Mutu
                    </a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        Manajemen Pengguna
                    </a>
                    <a href="{{ route('metrics.index') }}" class="{{ request()->routeIs('metrics.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up"></i>
                        MOV Pilot
                    </a>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'finance'], true))
                    <a href="{{ route('audit.index') }}" class="{{ request()->routeIs('audit.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        Riwayat Audit
                    </a>
                @endif
            </nav>

            <div class="sidebar-bottom">
                <div class="help-card">
                    <i class="bi bi-info-circle"></i>
                    <b>Pusat Bantuan</b>
                    <small>Hubungi administrator sistem jika memerlukan bantuan.</small>
                </div>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <button class="btn btn-light d-lg-none" id="menuToggle" type="button" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <div class="breadcrumb-text">
                    Area Kerja <span>/</span> @yield('crumb', 'Ringkasan Operasional')
                </div>

                <div class="user-menu">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <b>{{ auth()->user()->name }}</b>
                        <small>{{ auth()->user()->role_label }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-link text-secondary" title="Keluar" type="submit">
                            <i class="bi bi-box-arrow-right fs-5"></i>
                        </button>
                    </form>
                </div>
            </header>

            <section class="page-content">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                @yield('content')

                <div id="offlineNotice" class="alert alert-warning mx-3 mb-2" hidden>
                    Mode offline aktif. Reservasi baru dapat dicatat melalui halaman offline.
                </div>
            </section>
        </main>
    </div>

    <script>
        document.getElementById('menuToggle')?.addEventListener('click', () => {
            document.querySelector('.sidebar')?.classList.toggle('show');
        });

        const notice = document.getElementById('offlineNotice');
        const updateNetwork = () => {
            if (notice) {
                notice.hidden = navigator.onLine;
            }
        };

        window.addEventListener('online', updateNetwork);
        window.addEventListener('offline', updateNetwork);
        updateNetwork();
    </script>

    <script src="{{ asset('js/offline.js') }}" defer></script>
</body>
</html>
