<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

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
        $type     = $_POST['type'] ?? 'fixe';
        $qualite  = $_POST['qualite'] ?? 'HD';
        $mode     = $_POST['mode_enregistrement'] ?? 'continu';
        $url      = trim($_POST['url_live'] ?? '');
        $actif    = isset($_POST['actif']) ? 1 : 0;

        if (!$niveauId || $nom === '') {
            $erreur = 'Le niveau et le nom sont obligatoires.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO cameras (niveau_id, nom, type, qualite, mode_enregistrement, url_live, actif)
                 VALUES (?,?,?,?,?,?,?)'
            );
            $stmt->execute([$niveauId, $nom, $type, $qualite, $mode, $url ?: null, $actif]);
            $_SESSION['flash'] = "Caméra « $nom » créée.";
            header('Location: index.php'); exit;
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Nouvelle caméra';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Nouvelle caméra</h1></div>
            <div class="dash-panel" style="max-width:700px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <label>Niveau *</label>
                    <select name="niveau_id" class="dash-select" required>
                        <option value="">— Sélectionner un niveau —</option>
                        <?php foreach ($niveaux as $n): ?>
                            <option value="<?= $n['id'] ?>" <?= ($_POST['niveau_id']??'')==$n['id']?'selected':'' ?>>
                                <?= e($n['site_nom'].' · '.$n['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Nom de la caméra *</label>
                    <input type="text" name="nom" class="dash-input" required
                           placeholder="Caméra 01 · Vue générale" value="<?= e($_POST['nom'] ?? '') ?>">

                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label>Type</label>
                            <select name="type" class="dash-select">
                                <option value="fixe">Fixe</option>
                                <option value="rotative">Rotative</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Qualité</label>
                            <select name="qualite" class="dash-select">
                                <option value="HD">HD</option>
                                <option value="normale">Normale</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Enregistrement</label>
                            <select name="mode_enregistrement" class="dash-select">
                                <option value="continu">Continu</option>
                                <option value="optimise">Optimisé</option>
                            </select>
                        </div>
                    </div>

                    <label>URL du flux LIVE</label>
                    <input type="text" name="url_live" class="dash-input"
                           placeholder="https://... ou rtsp://..."
                           value="<?= e($_POST['url_live'] ?? '') ?>">

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="actif" id="actif" checked>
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
