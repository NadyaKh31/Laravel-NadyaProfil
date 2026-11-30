<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Profile - Nadya Khairunnisa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --pink-soft: #ffb6c1;
            --pink-accent: #f48fb1;
            --green-soft: #a5d6a7;
            --green-dark: #2e7d32;
            --text-dark: #2b2b2b;
        }
        body {
            background: linear-gradient(180deg, #fff8fa 0%, #f3fbf4 100%);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background: linear-gradient(90deg, var(--pink-soft), var(--green-soft));
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #1f2d23 !important;
            font-weight: 600;
        }
        .navbar-custom .nav-link:hover {
            color: #880e4f !important;
        }
        .card-soft {
            background-color: #ffffff;
            border: 2px solid var(--pink-soft);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(165, 214, 167, 0.28);
        }
        .badge-green-soft {
            background-color: var(--green-soft);
            color: #1b5e20;
            font-weight: 600;
        }
        .btn-soft-pink {
            background-color: var(--pink-accent);
            border-color: var(--pink-accent);
            color: #ffffff;
            font-weight: 600;
        }
        .btn-soft-pink:hover {
            background-color: #ec709a;
            border-color: #ec709a;
            color: #ffffff;
        }
        footer.footer-custom {
            background: linear-gradient(90deg, var(--green-soft), var(--pink-soft));
            color: #1f2d23;
            font-weight: 600;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/">NadyaProfile</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/about">About</a>
                <a class="nav-link" href="/services">Services</a>
                <a class="nav-link" href="/portofolio">Portofolio</a>
                <a class="nav-link" href="/contact">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        @yield('content')
    </div>

    <footer class="footer-custom text-center p-3">
        © 2026 Nadya Khairunnisa — Website Profile Laravel 12
    </footer>
</body>
</html>