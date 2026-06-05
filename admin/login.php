<?php
require '../connexion.php';
session_start();

if (isset($_SESSION['admin'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Identifiant ou mot de passe incorrect.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}

$page_title = 'Connexion Admin';
include '../_head.php';
?>

<style>
    .login-wrap {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .login-card {
        background: var(--dark2);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 3rem 2.5rem;
        width: 100%;
        max-width: 400px;
    }

    .login-logo {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--cream);
        text-align: center;
        margin-bottom: 0.4rem;
    }

    .login-logo span { color: var(--orange); }

    .login-sub {
        text-align: center;
        font-size: 0.8rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 2.5rem;
    }

    .field { margin-bottom: 1.2rem; }

    .field label {
        display: block;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--muted);
        margin-bottom: 0.5rem;
    }

    .field input {
        width: 100%;
        padding: 0.75rem 1rem;
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        color: var(--cream);
        font-family: 'Syne', sans-serif;
        font-size: 0.925rem;
        transition: border-color 0.2s;
    }

    .field input:focus {
        outline: none;
        border-color: var(--orange);
    }

    .field input::placeholder { color: var(--muted); }

    .login-btn {
        width: 100%;
        padding: 0.85rem;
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
        margin-top: 0.5rem;
        transition: background 0.2s, transform 0.15s;
    }

    .login-btn:hover { background: var(--orange-dim); transform: translateY(-1px); }

    .back {
        display: block;
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.8rem;
        color: var(--muted);
    }

    .back a { color: var(--orange); }
</style>

<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">Mon<span>Blog</span></div>
        <p class="login-sub">Espace administrateur</p>

        <?php if ($error): ?>
            <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field">
                <label for="username">Identifiant</label>
                <input type="text" id="username" name="username" placeholder="admin" required
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="login-btn">Se connecter</button>
        </form>

        <p class="back"><a href="../index.php">← Retour au blog</a></p>
    </div>
</div>

</body>
</html>
