<?php
require_once __DIR__ . '/../components/fonctions.php';

if (estConnecteAdmin()) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée. Merci de réessayer.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['mot_de_passe'] ?? '';

        $stmt = $pdo->prepare('SELECT * FROM administrateurs WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($mdp, $admin['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_prenom'] = $admin['prenom'];
            $_SESSION['admin_role'] = $admin['role'];
            header('Location: ' . BASE_URL . 'admin/dashboard.php');
            exit;
        }
        $erreur = 'Email ou mot de passe incorrect.';
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Connexion administrateur';
$bodyClass = 'page-login';
include __DIR__ . '/../components/header.php';
?>

<div class="login-bg">
    <div class="login-orb orb-1"></div>
    <div class="login-orb orb-2"></div>
    <div class="login-orb orb-3"></div>
</div>

<div class="login-wrapper">
    <div class="login-card">
        <div class="text-center mb-4">
            <!-- LOGO ICI -->
            <img src="<?= BASE_URL ?>img/logo.png" alt="VISUBAT" height="60" class="mb-3">
            <p class="login-sub">Connectez-vous à votre espace d'administration</p>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-danger py-2" style="border-radius:14px;font-size:.85rem;">
                <i class="fas fa-circle-exclamation me-2"></i><?= e($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <label class="form-label">Adresse email</label>
            <div class="input-icon-wrap mb-3">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>

            <label class="form-label">Mot de passe</label>
            <div class="input-icon-wrap mb-4">
                <i class="fas fa-lock"></i>
                <input type="password" name="mot_de_passe" required>
            </div>

            <button type="submit" class="btn-login">Se connecter</button>
        </form>

        <p class="login-footer-text mt-4">
            <a href="<?= BASE_URL ?>index.php">Accueil</a>
        </p>
    </div>
</div>
