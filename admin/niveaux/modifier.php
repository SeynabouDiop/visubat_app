<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM niveaux WHERE id = ?');
$stmt->execute([$id]);
$niveau = $stmt->fetch();
if (!$niveau) { http_response_code(404); exit('Niveau introuvable.'); }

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
            $pdo->prepare('UPDATE niveaux SET site_id=?, nom=?, ordre=? WHERE id=?')
                ->execute([$siteId, $nom, $ordre, $id]);
            $_SESSION['flash'] = "Niveau modifié.";
            header('Location: index.php'); exit;
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Modifier niveau';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Modifier le niveau</h1></div>
            <div class="dash-panel" style="max-width:600px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <label>Site *</label>
                    <select name="site_id" class="dash-select" required>
                        <?php foreach ($sites as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $niveau['site_id']==$s['id']?'selected':'' ?>>
                                <?= e($s['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label>Nom du niveau *</label>
                    <input type="text" name="nom" class="dash-input" required value="<?= e($niveau['nom']) ?>">
                    <label>Ordre</label>
                    <input type="number" name="ordre" class="dash-input" value="<?= (int)$niveau['ordre'] ?>">
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn-dash-primary">Enregistrer</button>
                        <a href="index.php" class="btn-dash-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
