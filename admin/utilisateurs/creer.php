<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$erreur = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée.';
    } else {
        $prenom = trim($_POST['prenom'] ?? '');
        $nom    = trim($_POST['nom'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $mdp    = $_POST['mot_de_passe'] ?? '';
        $role   = $_POST['role'] ?? 'digiplanit';

        if ($prenom === '' || $nom === '' || $email === '' || strlen($mdp) < 6) {
            $erreur = 'Tous les champs sont requis (mot de passe ≥ 6 caractères).';
        } else {
            $exists = $pdo->prepare('SELECT id FROM administrateurs WHERE email = ?');
            $exists->execute([$email]);
            if ($exists->fetch()) {
                $erreur = 'Cet email est déjà utilisé.';
            } else {
                $hash = password_hash($mdp, PASSWORD_BCRYPT);
                $pdo->prepare(
                    'INSERT INTO administrateurs (prenom, nom, email, mot_de_passe, role) VALUES (?,?,?,?,?)'
                )->execute([$prenom, $nom, $email, $hash, $role]);
                $_SESSION['flash'] = "Administrateur « $prenom $nom » créé.";
                header('Location: index.php'); exit;
            }
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Nouvel admin';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Nouvel administrateur</h1></div>
            <div class="dash-panel" style="max-width:600px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" class="dash-input" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nom *</label>
                            <input type="text" name="nom" class="dash-input" required>
                        </div>
                    </div>
                    <label>Email *</label>
                    <input type="email" name="email" class="dash-input" required>
                    <label>Mot de passe *</label>
                    <input type="password" name="mot_de_passe" class="dash-input" required minlength="6">
                    <label>Rôle</label>
                    <select name="role" class="dash-select">
                        <option value="digiplanit">DIGIPLANIT (global)</option>
                        <option value="promoteur">Promoteur immobilier</option>
                    </select>
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn-dash-primary">Créer</button>
                        <a href="index.php" class="btn-dash-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

