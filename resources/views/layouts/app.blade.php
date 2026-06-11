<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Melani Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Transisi halus saat mode berubah */
        body { transition: background-color 0.4s ease, color 0.4s ease; }

        /* Menggunakan variabel Bootstrap agar warna otomatis menyesuaikan mode */
        .navbar { background-color: var(--bs-body-bg) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }

        /* Warna aksen tetap konsisten di kedua mode */
        .text-accent { color: #d46c85 !important; }

        /* Styling tambahan agar nav-link tetap terlihat jelas */
        .nav-link.active { color: #d46c85 !important; font-weight: bold; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-accent" href="/">Portofolio.</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navContent">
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
                        <a class="nav-link
                            {{ request()->url() == url($m[0]) ? 'active' : '' }}"
                            href="{{ url($m[0]) }}">
                            {{ $m[1] }}
                        </a>
                    </li>

                    @endforeach
                    <li class="nav-item ms-lg-3">
                        <button id="theme-toggle" class="btn btn-outline-secondary btn-sm">Theme</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="py-4 text-center">
        &copy; {{ date('Y') }} Melani Anggraena Portfolio
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const toggleBtn = document.getElementById('theme-toggle');
        const html = document.documentElement;

        // Terapkan tema yang tersimpan di localStorage saat halaman dimuat
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-bs-theme', savedTheme);

        toggleBtn.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            // Terapkan ke HTML agar seluruh komponen Bootstrap berubah
            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    </script>
</body>
</html>
