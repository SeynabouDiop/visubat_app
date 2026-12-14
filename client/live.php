<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerClient();

$cameraId = (int)($_GET['camera'] ?? 0);
$clientSiteId = $_SESSION['client_site_id'];

/* ==========================================
   CAS 1 : ON AFFICHE UNE CAMÉRA SPÉCIFIQUE
   ========================================== */
if ($cameraId > 0) {
    $stmt = $pdo->prepare(
        'SELECT c.*, n.nom AS niveau_nom 
         FROM cameras c
         JOIN niveaux n ON n.id = c.niveau_id
         WHERE c.id = ? AND n.site_id = ? AND c.actif = 1'
    );
    $stmt->execute([$cameraId, $clientSiteId]);
    $camera = $stmt->fetch();

    if (!$camera) { 
        $_SESSION['flash'] = "Cette caméra n'existe pas ou ne vous appartient pas.";
        header('Location: ' . BASE_URL . 'client/live.php'); exit;
    }

    enregistrerAcces($pdo, (int)$_SESSION['client_id'], $cameraId, 'live');

    $pageTitle = 'Visualisation LIVE';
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
                        <h1><?= e($camera['nom']) ?> <span class="live-tag ms-2"><i class="fas fa-circle"></i> LIVE</span></h1>
                        <p>Niveau : <?= e($camera['niveau_nom']) ?></p>
                    </div>
                    <!-- CHEMIN CORRIGÉ AVEC BASE_URL -->
                    <a href="<?= BASE_URL ?>client/live.php" class="btn-dash-secondary"><i class="fas fa-arrow-left me-2"></i>Retour aux caméras</a>
                </div>
                
                <div class="replay-result mt-4">
                    <div class="live-preview large position-relative" style="background:#000; min-height:400px; display:flex; align-items:center; justify-content:center; border-radius:20px; overflow:hidden;">
                        <?php if ($camera['url_live']): ?>
                            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1200&q=80" alt="Live" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <div class="text-center text-white">
                                <i class="fas fa-video-slash fa-3x mb-3"></i>
                                <h4>Flux vidéo non disponible</h4>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <?php
    exit;
}

/* ==========================================
   CAS 2 : ON AFFICHE LA LISTE DES CAMÉRAS
   ========================================== */
$stmtNiv = $pdo->prepare('SELECT * FROM niveaux WHERE site_id = ? ORDER BY ordre, nom');
$stmtNiv->execute([$clientSiteId]);
$niveaux = $stmtNiv->fetchAll();

$pageTitle = 'Visualisation LIVE';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title">
                <h1>Visualisation LIVE</h1>
                <p>Choisissez une caméra pour la voir en direct.</p>
            </div>

            <?php if (!$niveaux): ?>
                <div class="alert alert-warning">Aucun niveau n'est configuré pour votre site.</div>
            <?php else: foreach ($niveaux as $niv): 
                $stmtCam = $pdo->prepare('SELECT * FROM cameras WHERE niveau_id = ? AND actif = 1');
                $stmtCam->execute([$niv['id']]);
                $cameras = $stmtCam->fetchAll();
            ?>
                <h3 class="mt-4 mb-3" style="font-weight:800;color:var(--bleu-marine);">
                    <i class="fas fa-layer-group text-orange me-2"></i><?= e($niv['nom']) ?>
                </h3>
                
                <div class="camera-grid">
                    <?php if (!$cameras): ?>
                        <p class="text-muted small">Aucune caméra active sur ce niveau.</p>
                    <?php else: foreach ($cameras as $cam): ?>
                        <div class="camera-card">
                            <div class="camera-preview-dash">
                                <span class="live-tag"><i class="fas fa-circle"></i> LIVE</span>
                                <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=400&q=60" alt="Cam">
                            </div>
                            <div class="camera-card-body">
                                <h4><?= e($cam['nom']) ?></h4>
                                <p><?= e($cam['type']) ?> · <?= e($cam['qualite']) ?></p>
                                <div class="camera-card-actions mt-2">
                                    <!-- CHEMIN CORRIGÉ AVEC BASE_URL -->
                                    <a href="<?= BASE_URL ?>client/live.php?camera=<?= $cam['id'] ?>" class="btn-dash-primary small w-100">
                                        <i class="fas fa-play me-1"></i> Voir le direct
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </main>
</div>