<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Aplikasi Perumahan' }}</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }

        .sidebar {
            height: 100vh;
            width: 230px;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #343a40;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: #ddd;
            font-size: 16px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #495057;
            color: #fff;
        }

        .content {
            margin-left: 240px;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <!-- Bagian atas -->
        <div>
            <h4 class="text-center text-white mb-4">PERUMAHAN</h4>

           @auth
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>

                {{-- MENU ADMIN --}}
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('unit_rumah.index') }}" class="{{ request()->routeIs('unit_rumah.*') ? 'active' : '' }}">🏡 Unit Rumah</a>
                    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">📄 Laporan</a>
                    <a href="{{ route('penghuni.index') }}" class="{{ request()->routeIs('penghuni.*') ? 'active' : '' }}">👥 Users</a>
                @endif

                {{-- MENU PEMBAYARAN (Admin & User bisa lihat) --}}
                <a href="{{ route('tagihan.index') }}" 
                    class="{{ request()->routeIs('tagihan.*') ? 'active' : '' }}">
                    💰 Tagihan
                </a>

                {{-- MENU LAPORAN khusus user --}}
                @if(Auth::user()->role === 'user')
                    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">📄 Laporan</a>
                @endif
            @endauth
        </div>

        <!-- Bagian bawah -->
        <div>
            @auth
                <hr class="border-light">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn w-100 text-start text-white" style="background:none; border:none; padding:12px 20px;">
                        🚪 Logout
                    </button>
                </form>
            @endauth
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        @if(isset($title))
            <h3>{{ $title }}</h3>
            <hr>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
