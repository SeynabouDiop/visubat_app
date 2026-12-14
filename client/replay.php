<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerClient();

$cameraId = (int)($_GET['camera'] ?? 0);
$clientSiteId = $_SESSION['client_site_id'];

/* ==========================================
   CAS 1 : ON AFFICHE LE REPLAY D'UNE CAMÉRA
   ========================================== */
if ($cameraId > 0) {
    $stmt = $pdo->prepare(
        'SELECT c.*, n.nom AS niveau_nom 
         FROM cameras c
         JOIN niveaux n ON n.id = c.niveau_id
         WHERE c.id = ? AND n.site_id = ?'
    );
    $stmt->execute([$cameraId, $clientSiteId]);
    $camera = $stmt->fetch();

    if (!$camera) { 
        header('Location: ' . BASE_URL . 'client/replay.php'); exit;
    }

    $resultat = null;
    $message = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $date = $_POST['date'] ?? '';
        $heure = $_POST['heure'] ?? '';
        if ($date && $heure) {
            $dt = $date . ' ' . $heure . ':00';
            $stmtVid = $pdo->prepare('SELECT * FROM enregistrements WHERE camera_id = ? AND date_debut <= ? AND date_fin >= ? LIMIT 1');
            $stmtVid->execute([$cameraId, $dt, $dt]);
            $resultat = $stmtVid->fetch();
            
            if ($resultat) {
                enregistrerAcces($pdo, (int)$_SESSION['client_id'], $cameraId, 'replay', $dt);
            } else {
                $message = 'Aucun enregistrement trouvé pour cette date et cette heure.';
            }
        }
    }
    $csrf = genererTokenCsrf();
    $pageTitle = 'Replay';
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
                        <h1><?= e($camera['nom']) ?> <span class="replay-tag ms-2"><i class="fas fa-clock-rotate-left"></i> REPLAY</span></h1>
                        <p>Niveau : <?= e($camera['niveau_nom']) ?></p>
                    </div>
                    <!-- CHEMIN CORRIGÉ AVEC BASE_URL -->
                    <a href="<?= BASE_URL ?>client/replay.php" class="btn-dash-secondary"><i class="fas fa-arrow-left me-2"></i>Retour aux caméras</a>
                </div>

                <form method="POST" class="replay-controls">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <div class="replay-control"><label>Date</label><input type="date" name="date" class="dash-input" required value="<?= e($_POST['date'] ?? '') ?>"></div>
                    <div class="replay-control"><label>Heure</label><input type="time" name="heure" class="dash-input" required value="<?= e($_POST['heure'] ?? '') ?>"></div>
                    <button type="submit" class="btn-dash-primary replay-search-btn"><i class="fas fa-search me-2"></i>Rechercher</button>
                </form>

                <?php if ($message): ?>
                    <div class="alert alert-warning mt-3"><?= e($message) ?></div>
                <?php endif; ?>

                <?php if ($resultat): ?>
                    <div class="replay-result mt-3">
                        <div class="live-preview large position-relative">
                            <span class="replay-tag"><i class="fas fa-clock-rotate-left"></i> REPLAY · <?= e($resultat['date_debut']) ?></span>
                            <video src="<?= BASE_URL ?>videos/enregistrements/<?= e($resultat['fichier']) ?>" controls style="width:100%; height:100%; background:#000; min-height:400px;"></video>
                        </div>
                    </div>
                <?php endif; ?>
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

$pageTitle = 'Replay';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title">
                <h1>Replay</h1>
                <p>Choisissez une caméra pour visionner les enregistrements passés.</p>
            </div>

            <?php if (!$niveaux): ?>
                <div class="alert alert-warning">Aucun niveau n'est configuré.</div>
            <?php else: foreach ($niveaux as $niv): 
                $stmtCam = $pdo->prepare('SELECT * FROM cameras WHERE niveau_id = ?');
                $stmtCam->execute([$niv['id']]);
                $cameras = $stmtCam->fetchAll();
            ?>
                <h3 class="mt-4 mb-3" style="font-weight:800;color:var(--bleu-marine);">
                    <i class="fas fa-layer-group text-orange me-2"></i><?= e($niv['nom']) ?>
                </h3>
                
                <div class="camera-grid">
                    <?php if (!$cameras): ?>
                        <p class="text-muted small">Aucune caméra sur ce niveau.</p>
                    <?php else: foreach ($cameras as $cam): ?>
                        <div class="camera-card">
                            <div class="camera-preview-dash offline-preview" style="aspect-ratio:16/10; display:flex; align-items:center; justify-content:center; background:#e9eef5;">
                                <i class="fas fa-clock-rotate-left fa-3x text-muted"></i>
                            </div>
                            <div class="camera-card-body">
                                <h4><?= e($cam['nom']) ?></h4>
                                <p>Enregistrements disponibles</p>
                                <div class="camera-card-actions mt-2">
                                    <!-- CHEMIN CORRIGÉ AVEC BASE_URL -->
                                    <a href="<?= BASE_URL ?>client/replay.php?camera=<?= $cam['id'] ?>" class="btn-dash-secondary small w-100">
                                        <i class="fas fa-search me-1"></i> Chercher une date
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