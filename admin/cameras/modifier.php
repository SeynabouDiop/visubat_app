<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM cameras WHERE id = ?');
$stmt->execute([$id]);
$camera = $stmt->fetch();
if (!$camera) { http_response_code(404); exit('Caméra introuvable.'); }

$niveaux = $pdo->query(
    'SELECT n.id, n.nom, s.nom AS site_nom
     FROM niveaux n JOIN sites s ON s.id = n.site_id
     ORDER BY s.nom, n.ordre, n.nom'
)->fetchAll();
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée.';
    } else {
        $niveauId = (int)($_POST['niveau_id'] ?? 0);
        $nom      = trim($_POST['nom'] ?? '');
        $actif    = isset($_POST['actif']) ? 1 : 0;

        if (!$niveauId || $nom === '') {
            $erreur = 'Le niveau et le nom sont obligatoires.';
        } else {
            $pdo->prepare(
                'UPDATE cameras
                 SET niveau_id=?, nom=?, type=?, qualite=?, mode_enregistrement=?, url_live=?, actif=?
                 WHERE id=?'
            )->execute([
                $niveauId, $nom,
                $_POST['type'] ?? 'fixe',
                $_POST['qualite'] ?? 'HD',
                $_POST['mode_enregistrement'] ?? 'continu',
                trim($_POST['url_live'] ?? '') ?: null,
                $actif, $id
            ]);
            $_SESSION['flash'] = "Caméra modifiée.";
            header('Location: index.php'); exit;
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Modifier caméra';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Modifier la caméra</h1></div>
            <div class="dash-panel" style="max-width:700px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <label>Niveau *</label>
                    <select name="niveau_id" class="dash-select" required>
                        <?php foreach ($niveaux as $n): ?>
                            <option value="<?= $n['id'] ?>" <?= $camera['niveau_id']==$n['id']?'selected':'' ?>>
                                <?= e($n['site_nom'].' · '.$n['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Nom *</label>
                    <input type="text" name="nom" class="dash-input" required value="<?= e($camera['nom']) ?>">

                    <div class="row g-3 mt-2">
                        <div class="col-md-4"><label>Type</label>
                            <select name="type" class="dash-select">
                                <option value="fixe"     <?= $camera['type']==='fixe'?'selected':'' ?>>Fixe</option>
                                <option value="rotative" <?= $camera['type']==='rotative'?'selected':'' ?>>Rotative</option>
                            </select></div>
                        <div class="col-md-4"><label>Qualité</label>
                            <select name="qualite" class="dash-select">
                                <option value="HD"      <?= $camera['qualite']==='HD'?'selected':'' ?>>HD</option>
                                <option value="normale" <?= $camera['qualite']==='normale'?'selected':'' ?>>Normale</option>
                            </select></div>
                        <div class="col-md-4"><label>Enregistrement</label>
                            <select name="mode_enregistrement" class="dash-select">
                                <option value="continu"  <?= $camera['mode_enregistrement']==='continu'?'selected':'' ?>>Continu</option>
                                <option value="optimise" <?= $camera['mode_enregistrement']==='optimise'?'selected':'' ?>>Optimisé</option>
                            </select></div>
                    </div>

                    <label>URL du flux LIVE</label>
                    <input type="text" name="url_live" class="dash-input" value="<?= e($camera['url_live'] ?? '') ?>">

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="actif" id="actif"
                               <?= $camera['actif']?'checked':'' ?>>
                        <label class="form-check-label" for="actif">Caméra active</label>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button class="btn-dash-primary">Enregistrer</button>
                        <a href="index.php" class="btn-dash-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
