<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM administrateurs WHERE id = ?');
$stmt->execute([$id]);
$u = $stmt->fetch();
if (!$u) { http_response_code(404); exit('Administrateur introuvable.'); }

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

        if ($prenom === '' || $nom === '' || $email === '') {
            $erreur = 'Prénom, nom et email sont requis.';
        } else {
            if ($mdp !== '') {
                if (strlen($mdp) < 6) {
                    $erreur = 'Le mot de passe doit faire au moins 6 caractères.';
                } else {
                    $hash = password_hash($mdp, PASSWORD_BCRYPT);
                    $pdo->prepare(
                        'UPDATE administrateurs
                         SET prenom=?, nom=?, email=?, mot_de_passe=?, role=? WHERE id=?'
                    )->execute([$prenom, $nom, $email, $hash, $role, $id]);
                }
            } else {
                // Conserver l'ancien hash
                $pdo->prepare(
                    'UPDATE administrateurs SET prenom=?, nom=?, email=?, role=? WHERE id=?'
                )->execute([$prenom, $nom, $email, $role, $id]);
            }
            if (!$erreur) {
                $_SESSION['flash'] = "Administrateur modifié.";
                header('Location: index.php'); exit;
            }
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Modifier admin';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Modifier l'administrateur</h1></div>
            <div class="dash-panel" style="max-width:600px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" class="dash-input" required value="<?= e($u['prenom']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Nom *</label>
                            <input type="text" name="nom" class="dash-input" required value="<?= e($u['nom']) ?>">
                        </div>
                    </div>
                    <label>Email *</label>
                    <input type="email" name="email" class="dash-input" required value="<?= e($u['email']) ?>">
                    <label>Nouveau mot de passe (laisser vide pour conserver l'actuel)</label>
                    <input type="password" name="mot_de_passe" class="dash-input">
                    <label>Rôle</label>
                    <select name="role" class="dash-select">
                        <option value="digiplanit" <?= $u['role']==='digiplanit'?'selected':'' ?>>DIGIPLANIT</option>
                        <option value="promoteur"  <?= $u['role']==='promoteur'?'selected':'' ?>>Promoteur</option>
                    </select>
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn-dash-primary">Enregistrer</button>
                        <a href="index.php" class="btn-dash-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

