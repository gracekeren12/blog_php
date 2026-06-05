<?php
require '../connexion.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: dashboard.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();
if (!$article) { header('Location: dashboard.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre   = trim($_POST['titre']   ?? '');
    $contenu = trim($_POST['contenu'] ?? '');

    if (!$titre)   $errors[] = 'Le titre est obligatoire.';
    if (!$contenu) $errors[] = 'Le contenu est obligatoire.';

    $imageName = $article['image'];

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Format d\'image non autorisé (jpg, jpeg, png, gif, webp).';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'L\'image ne doit pas dépasser 5 Mo.';
        } else {
            $uploadDir = __DIR__ . '/../uploads/';

            // Créer le dossier uploads s'il n'existe pas
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Supprimer l'ancienne image
            if ($article['image'] && file_exists($uploadDir . $article['image'])) {
                unlink($uploadDir . $article['image']);
            }

            $imageName = uniqid('img_', true) . '.' . $ext;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                $errors[] = 'Erreur lors de l\'upload de l\'image.';
                $imageName = $article['image'];
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE articles SET titre=?, contenu=?, image=? WHERE id=?");
        $stmt->execute([$titre, $contenu, $imageName, $id]);
        header('Location: dashboard.php?msg=updated');
        exit;
    }

    $article['titre']   = $titre;
    $article['contenu'] = $contenu;
}

$page_title = 'Modifier l\'article';
include '../_head.php';
?>

<style>
    .form-wrap {
        max-width: 780px;
        margin: 0 auto;
        padding: 2.5rem 2rem 4rem;
    }

    .form-header {
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border);
    }

    .form-header span {
        display: block;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--orange);
        margin-bottom: 6px;
    }

    .form-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        color: var(--cream);
    }

    .field { margin-bottom: 1.6rem; }

    .field label {
        display: block;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--muted);
        margin-bottom: 0.5rem;
    }

    .field input[type="text"],
    .field textarea {
        width: 100%;
        padding: 0.85rem 1rem;
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        color: var(--cream);
        font-family: 'Syne', sans-serif;
        font-size: 0.925rem;
        transition: border-color 0.2s;
        resize: vertical;
    }

    .field textarea { min-height: 280px; line-height: 1.7; }

    .field input:focus,
    .field textarea:focus {
        outline: none;
        border-color: var(--orange);
    }

    .field input::placeholder,
    .field textarea::placeholder { color: var(--muted); }

    .upload-zone {
        border: 2px dashed var(--border);
        border-radius: var(--radius);
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        position: relative;
    }

    .upload-zone:hover {
        border-color: var(--orange);
        background: rgba(232,121,26,0.04);
    }

    .upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .upload-zone svg { margin-bottom: 0.7rem; opacity: 0.5; }
    .upload-zone p   { font-size: 0.85rem; color: var(--muted); }
    .upload-zone em  { color: var(--orange); font-style: normal; }

    .preview-img {
        margin-top: 1rem;
        border-radius: var(--radius);
        max-height: 400px;
        object-fit: cover;
        border: 1px solid var(--border);
        width: 100%;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 2rem;
    }

    .submit-btn {
        padding: 0.85rem 2rem;
        background: var(--orange);
        color: var(--dark);
        border: none;
        border-radius: var(--radius);
        font-family: 'Syne', sans-serif;
        font-size: 0.875rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
    }

    .submit-btn:hover { background: var(--orange-dim); transform: translateY(-1px); }
</style>

<nav>
    <a href="../index.php" class="nav-logo">Mon<span>Blog</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" style="color:var(--muted); font-size:0.82rem;">Déconnexion</a>
    </div>
</nav>

<div class="form-wrap">
    <div class="form-header">
        <span>Édition</span>
        <h1>Modifier l'article</h1>
    </div>

    <?php foreach ($errors as $err): ?>
        <div class="flash flash-error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="field">
            <label for="titre">Titre de l'article</label>
            <input type="text" id="titre" name="titre"
                   value="<?= htmlspecialchars($article['titre']) ?>" required>
        </div>

        <div class="field">
            <label for="contenu">Contenu</label>
            <textarea id="contenu" name="contenu" required><?= htmlspecialchars($article['contenu']) ?></textarea>
        </div>

        <div class="field">
            <label>Image de couverture</label>
            <div class="upload-zone">
                <input type="file" name="image" id="imageInput" accept="image/*">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#E8791A" stroke-width="1.2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                <p>Glissez une nouvelle image ou <em>parcourez</em></p>
                <p style="font-size:0.75rem; margin-top:4px">Laisser vide pour conserver l'image actuelle</p>
            </div>

            <?php if (!empty($article['image'])): ?>
                <img src="../uploads/<?= htmlspecialchars($article['image']) ?>"
                     id="previewImg" class="preview-img" alt="Image actuelle">
            <?php else: ?>
                <img id="previewImg" class="preview-img" src="" alt="" style="display:none">
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn">Enregistrer les modifications</button>
            <a href="dashboard.php" class="btn btn-outline">Annuler</a>
        </div>

    </form>
</div>

<script>
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('previewImg');
    input.addEventListener('change', () => {
        const file = input.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>

<footer>&copy; <?= date('Y') ?> MonBlog</footer>
</body>
</html>