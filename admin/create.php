<?php
require '../connexion.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre   = trim($_POST['titre']   ?? '');
    $contenu = trim($_POST['contenu'] ?? '');

    if (!$titre)   $errors[] = 'Le titre est obligatoire.';
    if (!$contenu) $errors[] = 'Le contenu est obligatoire.';

    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Format d\'image non autorisé (jpg, jpeg, png, gif, webp).';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'L\'image ne doit pas dépasser 5 Mo.';
        } else {
            $imageName = uniqid('img_', true) . '.' . $ext;
            $dest = __DIR__ . '/../uploads/' . $imageName;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                $errors[] = 'Erreur lors de l\'upload de l\'image.';
                $imageName = null;
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO articles (titre, contenu, image) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $contenu, $imageName]);
        header('Location: dashboard.php?msg=created');
        exit;
    }
}

$page_title = 'Nouvel article';
include '../_head.php';
?>

<?= renderAdminForm('create', $errors, $_POST ?? []) ?>

<?php
function renderAdminForm($mode, $errors, $data, $article = null) {
    $isEdit  = $mode === 'edit';
    $action  = $isEdit ? 'edit.php?id=' . (int)($article['id'] ?? 0) : 'create.php';
    $title   = $isEdit ? 'Modifier l\'article' : 'Nouvel article';
    $btnText = $isEdit ? 'Enregistrer les modifications' : 'Publier l\'article';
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

    /* Upload zone */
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
        max-height: 200px;
        object-fit: cover;
        border: 1px solid var(--border);
        display: none;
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
        <span><?= $isEdit ? 'Édition' : 'Rédaction' ?></span>
        <h1><?= $title ?></h1>
    </div>

    <?php foreach ($errors as $err): ?>
        <div class="flash flash-error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data" action="<?= $action ?>">

        <div class="field">
            <label for="titre">Titre de l'article</label>
            <input type="text" id="titre" name="titre" placeholder="Un titre accrocheur…"
                   value="<?= htmlspecialchars($data['titre'] ?? $article['titre'] ?? '') ?>" required>
        </div>

        <div class="field">
            <label for="contenu">Contenu</label>
            <textarea id="contenu" name="contenu" placeholder="Rédigez votre article ici…" required><?= htmlspecialchars($data['contenu'] ?? $article['contenu'] ?? '') ?></textarea>
        </div>

        <div class="field">
            <label>Image de couverture <span style="color:var(--muted);text-transform:none;letter-spacing:0">(optionnel)</span></label>
            <div class="upload-zone" id="dropZone">
                <input type="file" name="image" id="imageInput" accept="image/*">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#E8791A" stroke-width="1.2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                <p>Glissez une image ici ou <em>parcourez</em></p>
                <p style="font-size:0.75rem; margin-top:4px">JPG, PNG, WEBP · max 5 Mo</p>
            </div>
            <?php if ($isEdit && !empty($article['image'])): ?>
                <img src="../uploads/<?= htmlspecialchars($article['image']) ?>" class="preview-img" id="previewImg" style="display:block">
                <p style="font-size:0.75rem; color:var(--muted); margin-top:6px">Laisser vide pour conserver l'image actuelle.</p>
            <?php else: ?>
                <img id="previewImg" class="preview-img" src="" alt="Aperçu">
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn"><?= $btnText ?></button>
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
            const url = URL.createObjectURL(file);
            preview.src = url;
            preview.style.display = 'block';
        }
    });
</script>

<footer>&copy; <?= date('Y') ?> MonBlog</footer>
</body>
</html>
<?php
}
?>
