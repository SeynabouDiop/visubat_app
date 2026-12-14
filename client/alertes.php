<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerClient();

// Traitement : Marquer tout comme lu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCsrf($_POST['csrf'] ?? null)) {
    if (($_POST['action'] ?? '') === 'lire_tout') {
        $stmt = $pdo->prepare(
            'UPDATE alertes a 
             JOIN cameras c ON c.id = a.camera_id 
             JOIN niveaux n ON n.id = c.niveau_id
             SET a.lu = 1 
             WHERE n.site_id = ?'
        );
        $stmt->execute([$_SESSION['client_site_id']]);
        header('Location: alertes.php'); exit;
    }
}

// Récupération des alertes liées au site du client
$stmt = $pdo->prepare(
    'SELECT a.*, c.nom AS camera_nom 
     FROM alertes a
     JOIN cameras c ON c.id = a.camera_id
     JOIN niveaux n ON n.id = c.niveau_id
     WHERE n.site_id = ? 
     ORDER BY a.lu ASC, a.date_alerte DESC'
);
$stmt->execute([$_SESSION['client_site_id']]);
$alertes = $stmt->fetchAll();

$csrf = genererTokenCsrf();
$pageTitle = 'Mes alertes';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <main class="dashboard-main">
        <?php include __DIR__ . '/_topbar.php'; ?>

        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1>Alertes</h1>
                    <p>Suivez les événements marquants de votre chantier.</p>
                </div>
                <?php if (count($alertes) > 0): ?>
                    <form method="POST">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="lire_tout">
                        <button type="submit" class="btn-dash-secondary small"><i class="fas fa-check-double me-2"></i>Tout marquer comme lu</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="dash-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-bell me-2"></i>Notifications (<?= count($alertes) ?>)</h3>
                </div>
                
                <div class="alert-list">
                    <?php if (!$alertes): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-bell-slash fa-3x mb-3" style="opacity:0.3;"></i>
                            <h5>Aucune alerte</h5>
                            <p class="small">Vous n'avez aucune notification pour le moment.</p>
                        </div>
                    <?php else: foreach ($alertes as $a): ?>
                        <div class="alert-item <?= $a['lu'] ? '' : 'unread' ?>">
                            <div class="alert-icon <?= $a['type'] === 'mouvement' ? 'orange' : ($a['type'] === 'hors_ligne' ? 'red' : 'blue') ?>">
                                <i class="fas fa-<?= $a['type'] === 'mouvement' ? 'person-running' : ($a['type'] === 'hors_ligne' ? 'plug-circle-xmark' : 'circle-info') ?>"></i>
                            </div>
                            <div class="alert-content">
                                <strong><?= e($a['camera_nom']) ?></strong>
                                <p><?= e($a['message']) ?></p>
                                <small><?= date('d/m/Y à H:i', strtotime($a['date_alerte'])) ?></small>
                            </div>
                            <?php if (!$a['lu']): ?>
                                <span class="alert-badge">Nouveau</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>