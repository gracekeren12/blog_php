<?php
require 'connexion.php';
session_start();

$page_title = 'Mon Blog';
include '_head.php';

$stmt = $pdo->query("SELECT * FROM articles ORDER BY date_creation DESC");
$articles = $stmt->fetchAll();
?>

<nav>
    <a href="index.php" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="index.php" class="active">Articles</a>
        <?php if (isset($_SESSION['admin'])): ?>
            <a href="admin/dashboard.php">Admin</a>
            <a href="admin/logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="admin/login.php" class="btn btn-outline">Connexion</a>
        <?php endif; ?>
    </div>
</nav>

<style>
    .hero {
        padding: 5rem 2.5rem 3rem;
        max-width: 900px;
        margin: 0 auto;
    }

    .hero-tag {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--orange);
        margin-bottom: 1rem;
        display: block;
    }

    .hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2.4rem, 6vw, 4rem);
        line-height: 1.1;
        color: var(--cream);
        margin-bottom: 1rem;
    }

    .hero p {
        color: var(--muted);
        font-size: 1rem;
        max-width: 480px;
    }

    .divider {
        width: 48px;
        height: 2px;
        background: var(--orange);
        margin: 2rem auto 3rem;
    }

    .articles-grid {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 2.5rem 4rem;
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .article-row {
        display: grid;
        grid-template-columns: 220px 1fr;
        background: var(--dark2);
        border-radius: var(--radius);
        overflow: hidden;
        border: 1px solid var(--border);
        transition: border-color 0.25s, transform 0.2s;
        margin-bottom: 14px;
    }

    .article-row:hover {
        border-color: rgba(232,121,26,0.5);
        transform: translateY(-2px);
    }

    .article-row .thumb {
        width: 220px;
        height: 160px;
        object-fit: cover;
    }

    .article-row .thumb-placeholder {
        width: 220px;
        height: 160px;
        background: var(--dark3);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .thumb-placeholder svg { opacity: 0.25; }

    .article-body {
        padding: 1.4rem 1.6rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .article-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.6rem;
    }

    .article-date {
        font-size: 0.75rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .article-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--cream);
        line-height: 1.25;
        margin-bottom: 0.6rem;
    }

    .article-excerpt {
        font-size: 0.875rem;
        color: var(--muted);
        line-height: 1.65;
        flex: 1;
    }

    .article-link {
        margin-top: 1rem;
        font-size: 0.78rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--orange);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .article-link svg { transition: transform 0.2s; }
    .article-row:hover .article-link svg { transform: translateX(4px); }

    .empty {
        text-align: center;
        padding: 5rem 2rem;
        color: var(--muted);
    }

    .empty p { font-size: 1.1rem; margin-bottom: 1.5rem; }
</style>

<section class="hero">
    <span class="hero-tag">✦ Le journal</span>
    <h1>Idées, récits<br>& inspirations</h1>
    <p>Des articles écrits avec soin, sur les sujets qui comptent.</p>
</section>

<div class="articles-grid">

    <?php if (empty($articles)): ?>
        <div class="empty">
            <p>Aucun article pour le moment.</p>
            <?php if (isset($_SESSION['admin'])): ?>
                <a href="admin/create.php" class="btn">Écrire le premier article</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php foreach ($articles as $a): ?>
        <article class="article-row">

            <?php if (!empty($a['image'])): ?>
                <img class="thumb" src="uploads/<?= htmlspecialchars($a['image']) ?>" alt="<?= htmlspecialchars($a['titre']) ?>">
            <?php else: ?>
                <div class="thumb-placeholder">
                    <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="#E8791A" stroke-width="1.2">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                </div>
            <?php endif; ?>

            <div class="article-body">
                <div>
                    <div class="article-meta">
                        <span class="article-date"><?= date('d M Y', strtotime($a['date_creation'])) ?></span>
                    </div>
                    <h2 class="article-title"><?= htmlspecialchars($a['titre']) ?></h2>
                    <p class="article-excerpt"><?= htmlspecialchars(mb_substr(strip_tags($a['contenu']), 0, 140)) ?>…</p>
                </div>
                <a class="article-link" href="article.php?id=<?= (int)$a['id'] ?>">
                    Lire la suite
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<footer>&copy; <?= date('Y') ?> MonBlogg — Tous droits réservés</footer>
</body>
</html>
