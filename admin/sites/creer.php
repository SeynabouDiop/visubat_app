<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$erreur = null;
$admins = $pdo->query("SELECT id, prenom, nom FROM administrateurs WHERE role='promoteur' ORDER BY nom")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée.';
    } else {
        $nom = trim($_POST['nom'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $ville = trim($_POST['ville'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $adminId = $_POST['admin_site_id'] !== '' ? (int)$_POST['admin_site_id'] : null;

        if ($nom === '' || $adresse === '' || $ville === '') {
            $erreur = 'Nom, adresse et ville sont obligatoires.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO sites (nom, adresse, ville, description, admin_site_id) VALUES (?,?,?,?,?)');
            $stmt->execute([$nom, $adresse, $ville, $description ?: null, $adminId]);
            $_SESSION['flash'] = "Site « $nom » créé.";
            header('Location: index.php');
            exit;
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Nouveau site';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Nouveau site</h1></div>
            <div class="dash-panel" style="max-width:700px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <label>Nom du site *</label>
                    <input type="text" name="nom" class="dash-input" required value="<?= e($_POST['nom'] ?? '') ?>">

                    <label>Adresse *</label>
                    <input type="text" name="adresse" class="dash-input" required value="<?= e($_POST['adresse'] ?? '') ?>">

                    <label>Ville *</label>
                    <input type="text" name="ville" class="dash-input" required value="<?= e($_POST['ville'] ?? '') ?>">

                    <label>Description</label>
                    <textarea name="description" class="dash-input" rows="3"><?= e($_POST['description'] ?? '') ?></textarea>

                    <label>Administrateur promoteur (optionnel)</label>
                    <select name="admin_site_id" class="dash-select">
                        <option value="">— DIGIPLANIT —</option>
                        <?php foreach ($admins as $a): ?>
                            <option value="<?= $a['id'] ?>"><?= e($a['prenom'].' '.$a['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn-dash-primary">Enregistrer</button>
                        <a href="index.php" class="btn-dash-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>