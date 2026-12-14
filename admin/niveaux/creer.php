<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$sites = $pdo->query('SELECT id, nom FROM sites ORDER BY nom')->fetchAll();
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée.';
    } else {
        $siteId = (int)($_POST['site_id'] ?? 0);
        $nom    = trim($_POST['nom'] ?? '');
        $ordre  = (int)($_POST['ordre'] ?? 0);

        if (!$siteId || $nom === '') {
            $erreur = 'Le site et le nom sont obligatoires.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO niveaux (site_id, nom, ordre) VALUES (?,?,?)');
            $stmt->execute([$siteId, $nom, $ordre]);
            $_SESSION['flash'] = "Niveau « $nom » créé.";
            header('Location: index.php'); exit;
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Nouveau niveau';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Nouveau niveau</h1></div>
            <div class="dash-panel" style="max-width:600px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <label>Site *</label>
                    <select name="site_id" class="dash-select" required>
                        <option value="">— Sélectionner un site —</option>
                        <?php foreach ($sites as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($_POST['site_id']??'')==$s['id']?'selected':'' ?>>
                                <?= e($s['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label>Nom du niveau *</label>
                    <input type="text" name="nom" class="dash-input" required
                           placeholder="RDC, Étage 1, Bloc A..." value="<?= e($_POST['nom'] ?? '') ?>">
                    <label>Ordre d'affichage</label>
                    <input type="number" name="ordre" class="dash-input" value="<?= (int)($_POST['ordre'] ?? 0) ?>">
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn-dash-primary">Enregistrer</button>
                        <a href="index.php" class="btn-dash-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
