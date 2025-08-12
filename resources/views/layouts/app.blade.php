<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PT CAT | SLIPKU</title>
    <link rel="icon" href="{{ asset('images/CAT_Logo.ico') }}" type="image/x-icon">

    <!-- Fonts & Icons -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Laravel Vite (SCSS + JS) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Custom Styles -->
    <style>
    .navbar-brand {
    font-size: 1rem; /* ukuran default (mobile) */
}

@media (min-width: 768px) {
    .navbar-brand {
        font-size: 1.25rem; /* tablet */
    }
}

@media (min-width: 992px) {
    .navbar-brand {
        font-size: 1.5rem; /* desktop */
    }
}

        /* Bottom navbar for mobile screens */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid #ccc;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            z-index: 999;
            box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1);
            border-radius: 12px 12px 0 0;
        }

        .mobile-nav-item {
            flex: 1;
            text-align: center;
            font-size: 14px;
            color: #333;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #ccc;
        }

        .mobile-nav-item:last-child {
            border-right: none;
        }

        .mobile-nav-item i {
            font-size: 24px;
            margin-bottom: 4px;
        }

        .mobile-nav-item.active,
        .mobile-nav-item:hover {
            color: #eb000d;
        }

        /* Hide arrow on dropdown */
        a.dropdown-toggle::after {
            display: none !important;
        }

        /* Preloader styles */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: #ffffff;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        body.loaded #preloader {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.5s ease;
        }
    </style>
</head>

<body>
    <div id="app">

        <!-- Preloader Spinner -->
        <div id="preloader">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <!-- Navbar (Admin or All-Akses) -->
        @canany(['all-akses', 'admin-akses', 'demo-akses'])
            <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        SLIPKU | MANAGEMENT SYSTEM
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <!-- Right Side -->
                        <ul class="navbar-nav ms-auto">
                            @guest
                                @if (Route::has('login'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                    </li>
                                @endif
                            @else
                                <li><a class="nav-link" href="{{ route('payrolls.index') }}">Kelola Penggajian</a></li>
                                <li><a class="nav-link" href="{{ route('users.index') }}">Kelola Pengguna</a></li>
                                @can('all-akses')
                                    <li><a class="nav-link" href="{{ route('roles.index') }}">Kelola Role</a></li>
                                @endcan
                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->name }}
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('users.edit', Auth::user()->id) }}">Ubah
                                            Profile Anda</a>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>
        @endcanany

        <!-- Bottom Navbar (Mobile Only) -->
        @can('user-akses')
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        SLIPKU | MANAGEMENT SYSTEM
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <!-- Right Side -->
                        <ul class="navbar-nav ms-auto">
                            @guest
                                @if (Route::has('login'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                    </li>
                                @endif
                            @else
                            <li><a class="nav-link" href="{{ route('slip.index') }}">Slip Anda</a></li>
                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->name }}
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('profile.edit', Auth::user()->id) }}">Ubah Profile Anda</a>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>

        <nav class="mobile-bottom-nav d-md-none">
            <a href="{{ route('slip.index') }}" class="mobile-nav-item {{ request()->is('slip*') ? 'active' : '' }}">
                <i class="fa fa-file-alt"></i>
                <span>Slip</span>
            </a>

            <div class="mobile-nav-item dropdown p-0 m-0">
                <a id="navbarDropdown"
                    class="dropdown-toggle d-flex flex-column align-items-center text-decoration-none text-dark w-100"
                    href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-user"></i>
                    <span style="font-size: 14px;">{{ Auth::user()->name }}</span>
                </a>

                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="{{ route('profile.edit', Auth::user()->id) }}">
                        Ubah Profile Anda
                    </a>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </nav>
        @endcan

        <!-- Main Content Area -->
        @canany(['all-akses', 'admin-akses', 'demo-akses'])
            <main class="py-4">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    @if (session('error'))
                                        <div class="alert alert-danger">
                                            {{ session('error') }}
                                        </div>
                                    @endif
                                    @yield('content')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        @endcanany

        @canany('user-akses')
            <main class="py-4">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            @yield('content')
                        </div>
                    </div>
                </div>
            </main>
        @endcanany
    </div>

    <!-- Global Scripts -->
    <script>
        // Debounce utility untuk input pencarian (500ms)
        function debounce(func, delay) {
            let timeout;
            return function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, arguments), delay);
            };
        }

        // Auto-submit form saat input berubah (fitur pencarian/filter)
        const searchInput = document.getElementById('searchInput');
        const form = document.getElementById('filterForm');
        if (searchInput && form) {
            searchInput.addEventListener('input', debounce(() => {
                form.submit();
            }, 500));
        }

        // Sembunyikan preloader setelah halaman selesai dimuat
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.body.classList.add('loaded');
            }, 1000); // delay 1 detik
        });

        // Ganti koma menjadi titik secara otomatis saat user mengetik
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input[type="text"]').forEach(input => {
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/,/g, '.');
                });
            });
        });
    </script>
</body>

</html>
