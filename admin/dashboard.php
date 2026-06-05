<?php
require '../connexion.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Suppression d'article
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    // Supprimer l'image associée
    $stmt = $pdo->prepare("SELECT image FROM articles WHERE id = ?");
    $stmt->execute([$delId]);
    $row = $stmt->fetch();
    if ($row && $row['image'] && file_exists('../upload/' . $row['image'])) {
        unlink('../upload/' . $row['image']);
    }
    $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$delId]);
    header('Location: dashboard.php?msg=deleted');
    exit;
}

$stmt = $pdo->query("SELECT * FROM articles ORDER BY date_creation DESC");
$articles = $stmt->fetchAll();

$page_title = 'Dashboard Admin';
include '../_head.php';
?>

<style>
    .admin-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 2.5rem 2rem;
    }

    .admin-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border);
    }

    .admin-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        color: var(--cream);
    }

    .admin-header h1 span {
        display: block;
        font-family: 'Syne', sans-serif;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--orange);
        font-weight: 400;
        margin-bottom: 4px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.2rem 1.4rem;
    }

    .stat-card .val {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.2rem;
        color: var(--orange);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-card .lbl {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--muted);
    }

    .table-wrap {
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead tr {
        border-bottom: 1px solid var(--border);
    }

    thead th {
        padding: 1rem 1.2rem;
        text-align: left;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--muted);
        font-weight: 500;
    }

    tbody tr {
        border-bottom: 1px solid rgba(232,121,26,0.08);
        transition: background 0.15s;
    }

    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(232,121,26,0.04); }

    tbody td {
        padding: 1rem 1.2rem;
        font-size: 0.9rem;
        color: var(--cream);
        vertical-align: middle;
    }

    .td-date { color: var(--muted); font-size: 0.8rem; }

    .td-img img {
        width: 52px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border);
    }

    .td-img .no-img {
        width: 52px;
        height: 40px;
        background: var(--dark3);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
    }

    .actions { display: flex; gap: 8px; }

    .action-btn {
        padding: 0.35rem 0.85rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        cursor: pointer;
        border: none;
        font-family: 'Syne', sans-serif;
        text-decoration: none;
        transition: opacity 0.15s, transform 0.15s;
    }

    .action-btn:hover { opacity: 0.8; transform: translateY(-1px); }
    .btn-edit   { background: rgba(232,121,26,0.15); color: var(--orange); }
    .btn-delete { background: rgba(239,68,68,0.1);   color: #f87171; }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--muted);
    }

    .empty-state p { margin-bottom: 1.5rem; }
</style>

<nav>
    <a href="../index.php" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="../index.php">Voir le blog</a>
        <a href="create.php" class="btn">+ Nouvel article</a>
        <a href="logout.php" style="color:var(--muted); font-size:0.82rem;">Déconnexion</a>
    </div>
</nav>

<div class="admin-wrap">

    <div class="admin-header">
        <h1>
            <span>Tableau de bord</span>
            Mes articles
        </h1>
        <a href="create.php" class="btn">+ Nouvel article</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'deleted'): ?>
            <div class="flash flash-error">Article supprimé.</div>
        <?php elseif ($_GET['msg'] === 'created'): ?>
            <div class="flash flash-success">Article publié avec succès !</div>
        <?php elseif ($_GET['msg'] === 'updated'): ?>
            <div class="flash flash-success">Article mis à jour !</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <div class="val"><?= count($articles) ?></div>
            <div class="lbl">Articles publiés</div>
        </div>
        <?php
        $recent = array_filter($articles, fn($a) => strtotime($a['date_creation']) > strtotime('-30 days'));
        ?>
        <div class="stat-card">
            <div class="val"><?= count($recent) ?></div>
            <div class="lbl">Ce mois-ci</div>
        </div>
    </div>

    <div class="table-wrap">
        <?php if (empty($articles)): ?>
            <div class="empty-state">
                <p>Aucun article pour le moment.</p>
                <a href="create.php" class="btn">Écrire le premier</a>
            </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Titre</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $a): ?>
                <tr>
                    <td class="td-img">
                        <?php if (!empty($a['image'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($a['image']) ?>" alt="">
                        <?php else: ?>
                            <div class="no-img">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#5f5040" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path d="m21 15-5-5L5 21"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="../article.php?id=<?= (int)$a['id'] ?>" style="color:var(--cream)">
                            <?= htmlspecialchars(mb_substr($a['titre'], 0, 55)) ?>
                        </a>
                    </td>
                    <td class="td-date"><?= date('d M Y', strtotime($a['date_creation'])) ?></td>
                    <td>
                        <div class="actions">
                            <a href="edit.php?id=<?= (int)$a['id'] ?>" class="action-btn btn-edit">Modifier</a>
                            <a href="dashboard.php?delete=<?= (int)$a['id'] ?>"
                               class="action-btn btn-delete"
                               onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>

<footer>&copy; <?= date('Y') ?> MonBlog</footer>
</body>
</html>
