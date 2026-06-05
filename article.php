<?php
require 'connexion.php';
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) { header('Location: index.php'); exit; }

$page_title = htmlspecialchars($article['titre']) . ' — Mon Blog';
include '_head.php';

// Articles connexes (les 3 derniers hors article courant)
$stmt2 = $pdo->prepare("SELECT id, titre, date_creation, image FROM articles WHERE id != ? ORDER BY date_creation DESC LIMIT 3");
$stmt2->execute([$id]);
$related = $stmt2->fetchAll();
?>

<nav>
    <a href="index.php" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="index.php">Articles</a>
        <?php if (isset($_SESSION['admin'])): ?>
            <a href="admin/dashboard.php">Admin</a>
            <a href="admin/logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="admin/login.php" class="btn btn-outline">Connexion</a>
        <?php endif; ?>
    </div>
</nav>

<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 2.5rem 2.5rem 0;
        transition: color 0.2s;
    }

    .back-link:hover { color: var(--orange); }

    .article-hero {
        max-width: 780px;
        margin: 0 auto;
        padding: 3rem 2.5rem 0;
    }

    .article-hero time {
        display: block;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--orange);
        margin-bottom: 1.2rem;
    }

    .article-hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2rem, 5vw, 3.2rem);
        font-weight: 600;
        line-height: 1.15;
        color: var(--cream);
        margin-bottom: 2rem;
    }

    .article-cover {
        max-width: 780px;
        margin: 0 auto 3rem;
        padding: 0 2.5rem;
    }

    .article-cover img {
        width: 100%;
        max-height: 460px;
        object-fit: cover;
        border-radius: 14px;
        border: 1px solid var(--border);
    }

    .article-content {
        max-width: 680px;
        margin: 0 auto;
        padding: 0 2.5rem;
        font-size: 1.05rem;
        line-height: 1.85;
        color: #d4c4b0;
    }

    .article-content p { margin-bottom: 1.4rem; }

    .article-divider {
        max-width: 680px;
        margin: 4rem auto;
        padding: 0 2.5rem;
        border: none;
        border-top: 1px solid var(--border);
    }

    .related {
        max-width: 780px;
        margin: 0 auto;
        padding: 0 2.5rem 4rem;
    }

    .related h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        color: var(--cream);
        margin-bottom: 1.5rem;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
    }

    .related-card {
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        transition: border-color 0.2s, transform 0.2s;
        text-decoration: none;
    }

    .related-card:hover {
        border-color: rgba(232,121,26,0.5);
        transform: translateY(-2px);
    }

    .related-card img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .related-card-body { padding: 0.9rem 1rem; }

    .related-card-date {
        font-size: 0.72rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 4px;
    }

    .related-card-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--cream);
        line-height: 1.3;
    }
</style>

<a class="back-link" href="index.php">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M19 12H5M12 5l-7 7 7 7"/>
    </svg>
    Retour aux articles
</a>

<header class="article-hero">
    <time datetime="<?= $article['date_creation'] ?>"><?= date('d M Y', strtotime($article['date_creation'])) ?></time>
    <h1><?= htmlspecialchars($article['titre']) ?></h1>
</header>

<?php if (!empty($article['image'])): ?>
<div class="article-cover">
    <img src="uploads/<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['titre']) ?>">
</div>
<?php endif; ?>

<div class="article-content">
    <?= nl2br(htmlspecialchars($article['contenu'])) ?>
</div>

<?php if (!empty($related)): ?>
<hr class="article-divider">
<section class="related">
    <h3>À lire aussi</h3>
    <div class="related-grid">
        <?php foreach ($related as $r): ?>
        <a class="related-card" href="article.php?id=<?= (int)$r['id'] ?>">
            <?php if (!empty($r['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($r['image']) ?>" alt="">
            <?php endif; ?>
            <div class="related-card-body">
                <span class="related-card-date"><?= date('d M Y', strtotime($r['date_creation'])) ?></span>
                <p class="related-card-title"><?= htmlspecialchars($r['titre']) ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<footer>&copy; <?= date('Y') ?> MonBlog — Tous droits réservés</footer>
</body>
</html>