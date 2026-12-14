<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM utilisateurs_finaux WHERE id = ?');
$stmt->execute([$id]);
$c = $stmt->fetch();
if (!$c) { http_response_code(404); exit('Client introuvable.'); }

$sites = $pdo->query('SELECT id, nom FROM sites ORDER BY nom')->fetchAll();
$niveaux = $pdo->query('SELECT id, nom, site_id FROM niveaux ORDER BY ordre, nom')->fetchAll();
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée.';
    } else {
        $prenom = trim($_POST['prenom'] ?? '');
        $nom    = trim($_POST['nom'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $mdp    = $_POST['mot_de_passe'] ?? '';
        $siteId = (int)($_POST['site_id'] ?? 0);
        $nivId  = ($_POST['niveau_id'] ?? '') !== '' ? (int)$_POST['niveau_id'] : null;
        $actif  = isset($_POST['actif']) ? 1 : 0;

        if ($prenom === '' || $nom === '' || $email === '' || !$siteId) {
            $erreur = 'Les champs obligatoires sont requis.';
        } else {
            if ($mdp !== '') {
                if (strlen($mdp) < 6) {
                    $erreur = 'Le mot de passe doit faire au moins 6 caractères.';
                } else {
                    $hash = password_hash($mdp, PASSWORD_BCRYPT);
                    $pdo->prepare(
                        'UPDATE utilisateurs_finaux
                         SET prenom=?, nom=?, email=?, mot_de_passe=?, site_id=?, niveau_id=?, actif=?
                         WHERE id=?'
                    )->execute([$prenom, $nom, $email, $hash, $siteId, $nivId, $actif, $id]);
                }
            } else {
                $pdo->prepare(
                    'UPDATE utilisateurs_finaux
                     SET prenom=?, nom=?, email=?, site_id=?, niveau_id=?, actif=?
                     WHERE id=?'
                )->execute([$prenom, $nom, $email, $siteId, $nivId, $actif, $id]);
            }
            if (!$erreur) {
                $_SESSION['flash'] = "Client modifié.";
                header('Location: index.php'); exit;
            }
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Modifier client';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">

    <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1>Modifier le client</h1></div>
            <div class="dash-panel" style="max-width:700px;">
                <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" class="dash-input" required value="<?= e($c['prenom']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Nom *</label>
                            <input type="text" name="nom" class="dash-input" required value="<?= e($c['nom']) ?>">
                        </div>
                    </div>
                    <label>Email *</label>
                    <input type="email" name="email" class="dash-input" required value="<?= e($c['email']) ?>">
                    <label>Nouveau mot de passe (vide = inchangé)</label>
                    <input type="password" name="mot_de_passe" class="dash-input">

                    <label>Site *</label>
                    <select name="site_id" class="dash-select" required id="siteSelect">
                        <?php foreach ($sites as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $c['site_id']==$s['id']?'selected':'' ?>>
                                <?= e($s['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Niveau</label>
                    <select name="niveau_id" class="dash-select" id="niveauSelect">
                        <option value="">— Tous —</option>
                        <?php foreach ($niveaux as $n): ?>
                            <option value="<?= $n['id'] ?>"
                                    data-site="<?= $n['site_id'] ?>"
                                    <?= $c['niveau_id']==$n['id']?'selected':'' ?>
                                    style="<?= $n['site_id']==$c['site_id']?'':'display:none;' ?>">
                                <?= e($n['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="actif" id="actif"
                               <?= $c['actif']?'checked':'' ?>>
                        <label class="form-check-label" for="actif">Compte actif</label>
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
<script>
document.getElementById('siteSelect').addEventListener('change', function() {
    const siteId = this.value;
    const sel = document.getElementById('niveauSelect');
    Array.from(sel.options).forEach(o => {
        if (!o.value) return;
        o.style.display = (o.dataset.site === siteId) ? '' : 'none';
    });
    sel.value = '';
});
</script>
