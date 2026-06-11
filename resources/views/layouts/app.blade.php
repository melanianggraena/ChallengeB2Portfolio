<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Melani Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Smooth transition */
        body,
        .navbar,
        .card,
        .btn,
        .alert,
        .badge,
        .form-control,
        footer {
            transition:
                background-color 0.4s ease,
                color 0.4s ease,
                border-color 0.4s ease,
                box-shadow 0.4s ease;
        }

        .navbar {
            background-color: var(--bs-body-bg) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .text-accent {
            color: #d46c85 !important;
        }

        .nav-link.active {
            color: #d46c85 !important;
            font-weight: bold;
        }

        .nav-link:hover {
            color: #d46c85 !important;
        }

        .card {
            transition:
                transform 0.3s ease,
                background-color 0.4s ease,
                color 0.4s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand fw-bold text-accent" href="/">
                Portofolio.
            </a>

            <button class="navbar-toggler"
                    data-bs-toggle="collapse"
                    data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto align-items-center">

                    @foreach([
                        ['/','Beranda'],
                        ['/tentang','Tentang'],
                        ['/portofolio','Portofolio'],
                        ['/blog','Blog'],
                        ['/kontak','Kontak']
                    ] as $m)

                    <li class="nav-item">
                        <a class="nav-link {{ request()->url() == url($m[0]) ? 'active' : '' }}"
                           href="{{ url($m[0]) }}">
                            {{ $m[1] }}
                        </a>
                    </li>

                    @endforeach

                    <li class="nav-item ms-lg-3">
                        <button id="theme-toggle"
                                class="btn btn-outline-secondary btn-sm">
                            🌙 Dark Mode
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="container py-5 flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="py-4 text-center">
        &copy; {{ date('Y') }} Melani Anggraena Portfolio
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script tambahan dari halaman lain --}}
    @stack('scripts')

    {{-- Dark Mode Script --}}
    <script>
        const toggleBtn = document.getElementById('theme-toggle');
        const html = document.documentElement;

        // Ambil tema dari localStorage
        const savedTheme = localStorage.getItem('theme') || 'light';

        // Terapkan tema menggunakan Bootstrap data-bs-theme
        html.setAttribute('data-bs-theme', savedTheme);

        // Update tulisan tombol
        function updateButton(theme) {
            toggleBtn.textContent =
                theme === 'light'
                ? '🌙 Dark Mode'
                : '☀️ Light Mode';
        }

        updateButton(savedTheme);

        toggleBtn.addEventListener('click', () => {

            const currentTheme = html.getAttribute('data-bs-theme');

            const newTheme =
                currentTheme === 'light'
                ? 'dark'
                : 'light';

            // Terapkan tema Bootstrap
            html.setAttribute('data-bs-theme', newTheme);

            // Simpan ke localStorage
            localStorage.setItem('theme', newTheme);

            // Update teks tombol
            updateButton(newTheme);
        });
    </script>

</body>
</html>
