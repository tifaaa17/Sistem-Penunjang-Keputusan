<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') | SPK SAW SLB Triasih</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142f5c;
            --blue: #174ea6;
            --blue-hover: #24549a;
            --background: #f4f6fa;
            --text: #263449;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            font-family: 'Inter', sans-serif;
            color: var(--text);
            font-size: 14px;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            background: var(--navy);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 3px;
        }

        .brand-title {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .menu-label {
            color: #9fb2d0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 27px 12px 12px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d5deec;
            padding: 11px 13px;
            border-radius: 7px;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s ease;
        }

        .sidebar .nav-link i {
            width: 20px;
            font-size: 17px;
            text-align: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: var(--blue-hover);
        }

        .logout-link {
            color: #e0e8f5 !important;
            background: transparent !important;
            border: 1px solid rgba(255,255,255,.2) !important;
            border-radius: 7px;
            width: 100%;
            padding: 11px 13px;
            text-align: left;
            cursor: pointer;
        }

        .logout-link:hover {
            background: #a83242 !important;
            border-color: #a83242 !important;
            color: white !important;
        }

        .content {
            margin-left: 255px;
            min-height: 100vh;
            padding: 25px 30px;
        }

        .topbar {
            background: white;
            padding: 17px 25px;
            border-radius: 9px;
            margin-bottom: 25px;
            border: 1px solid #e9edf3;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            background: white;
            border: 1px solid #e9edf3;
            border-radius: 10px;
            padding: 21px;
            height: 100%;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1fc;
            color: var(--blue);
            font-size: 21px;
        }

        .content-card {
            background: white;
            border: 1px solid #e9edf3;
            border-radius: 10px;
            padding: 22px;
        }

        .table thead th {
            background: #f6f8fb;
            color: #526176;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
            padding: 13px;
            border-bottom: 1px solid #e5eaf1;
        }

        .table tbody td {
            padding: 14px 13px;
            font-size: 13px;
            vertical-align: middle;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .content {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo SLB Triasih">

        <div>
            <div class="brand-title">SPK SAW</div>
            <small class="text-white-50">SLB Triasih</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="nav flex-column">

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>

        <a href="{{ route('murid.index') }}"
           class="nav-link {{ request()->routeIs('murid.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            Data Murid
        </a>

        <a href="{{ route('kriteria.index') }}"
           class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
            <i class="bi bi-list-check"></i>
            Data Kriteria
        </a>

        <a href="{{ route('subkriteria.index') }}"
           class="nav-link {{ request()->routeIs('subkriteria.*') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i>
            Data Subkriteria
        </a>

        <a href="{{ route('penilaian.index') }}"
           class="nav-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i>
            Data Penilaian
        </a>

    </nav>

    <div class="menu-label">PROSES SAW</div>

    <nav class="nav flex-column">

        <a href="{{ route('perhitungan.index') }}"
           class="nav-link {{ request()->routeIs('perhitungan.*') ? 'active' : '' }}">
            <i class="bi bi-calculator-fill"></i>
            Perhitungan SAW
        </a>

        <a href="{{ route('laporan.index') }}"
           class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            Laporan
        </a>

    </nav>

    <div class="mt-auto pt-4">

        <div class="border-top border-light border-opacity-25 pt-3 mb-3">
            <div class="d-flex align-items-center gap-2 px-2">
                <i class="bi bi-person-circle fs-4"></i>

                <div>
                    <div class="small fw-semibold">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </div>

                    <small class="text-white-50">Administrator</small>
                </div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="nav-link logout-link">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>

    </div>

</aside>

<main class="content">

    <header class="topbar">
        <div>
            <div class="fw-semibold">
                @yield('title', 'Dashboard')
            </div>

            <small class="text-secondary">
                Sistem Pendukung Keputusan SLB Triasih
            </small>
        </div>

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-4 text-secondary"></i>

            <span class="fw-semibold small">
                {{ auth()->user()->name ?? 'Administrator' }}
            </span>
        </div>
    </header>

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
