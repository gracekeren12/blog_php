<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Blog')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #E8791A;
            --cream: #F5F0E8;
            --muted: #8A8580;
            --dark: #1A1814;
            --dark2: #221F1A;
            --dark3: #2C2820;
            --border: rgba(255,255,255,0.07);
            --radius: 10px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background: var(--dark);
            color: var(--cream);
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 2.5rem;
            border-bottom: 1px solid var(--border);
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--cream);
        }

        .nav-logo span { color: var(--orange); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }

        .nav-links a {
            font-size: 0.85rem;
            color: var(--muted);
            transition: color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active { color: var(--cream); }

        .btn {
            display: inline-block;
            padding: 0.55rem 1.25rem;
            background: var(--orange);
            color: #fff;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .btn:hover { opacity: 0.88; }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--orange);
            color: var(--orange);
        }

        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.8rem;
            color: var(--muted);
            border-top: 1px solid var(--border);
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    <footer>&copy; {{ date('Y') }} MonBlogg — Tous droits réservés</footer>
</body>
</html>
