<?php
// _head.php — inclure en haut de chaque page
// Usage : include '_head.php'; avec $page_title défini avant
if (!isset($page_title)) $page_title = 'Mon Blog';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Syne:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange:     #E8791A;
            --orange-dim: #c45f0e;
            --dark:rgb(33, 30, 27);
            --dark2:rgb(126, 78, 30);
            --dark3:      #2a1c0d;
            --cream:      #f5ede0;
            --muted:      #9e8060;
            --border:     rgba(232,121,26,0.18);
            --radius:     10px;
        }

        body {
            font-family: 'Syne', sans-serif;
            background: var(--dark);
            color: var(--cream);
            min-height: 100vh;
        }

        a { color: var(--orange); text-decoration: none; }
        a:hover { color: var(--orange-dim); }

        /* ── NAV ── */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 2.5rem;
            border-bottom: 1px solid var(--border);
            background: var(--dark);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--cream);
            letter-spacing: 1px;
        }

        .nav-logo span { color: var(--orange); }

        .nav-links { display: flex; gap: 1.8rem; align-items: center; }

        .nav-links a {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            transition: color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active { color: var(--orange); }

        .btn {
            display: inline-block;
            padding: 0.5rem 1.3rem;
            background: var(--orange);
            color: var(--dark) !important;
            border-radius: var(--radius);
            font-size: 0.82rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        .btn:hover { background: var(--orange-dim); transform: translateY(-1px); }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--orange);
            color: var(--orange) !important;
        }

        .btn-outline:hover { background: var(--orange); color: var(--dark) !important; }

        /* ── FLASH MESSAGES ── */
        .flash {
            padding: 0.85rem 1.5rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        .flash-success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
        .flash-error   { background: rgba(239,68,68,0.12);  border: 1px solid rgba(239,68,68,0.3);  color: #fca5a5; }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            padding: 2rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.8rem;
            margin-top: 4rem;
        }
    </style>
