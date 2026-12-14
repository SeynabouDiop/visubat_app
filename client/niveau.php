<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerClient();

$niveauId = (int)($_GET['id'] ?? 0);

// Vérifie que ce niveau appartient bien au site du client
$stmt = $pdo->prepare('SELECT * FROM niveaux WHERE id = ? AND site_id = ?');
$stmt->execute([$niveauId, $_SESSION['client_site_id']]);
$niveau = $stmt->fetch();
if (!$niveau) { http_response_code(403); exit('Accès refusé.'); }

$stmt = $pdo->prepare('SELECT * FROM cameras WHERE niveau_id = ? AND actif = 1 ORDER BY nom');
$stmt->execute([$niveauId]);
$cameras = $stmt->fetchAll();

$pageTitle = 'Niveau ' . $niveau['nom'];
include __DIR__ . '/../composants/header.php';
?>
<div class="page-dashboard">
    <main class="dashboard-main" style="margin-left:0;">
        <div class="dashboard-topbar">
            <a href="dashboard.php" class="btn-dash-secondary small"><i class="fas fa-arrow-left me-1"></i> Retour</a>
            <div class="topbar-user ms-auto"><i class="fas fa-user-circle"></i> <?= e($_SESSION['client_prenom']) ?></div>
        </div>
        <div class="dashboard-content">
            <div class="dash-page-title"><h1><?= e($niveau['nom']) ?></h1><p>Choisissez une caméra.</p></div>
            <div class="camera-grid">
            <?php if (!$cameras): ?>
                <div class="dash-panel text-center text-muted py-4 w-100">Aucune caméra sur ce niveau.</div>
            <?php else: foreach ($cameras as $c): ?>
                <div class="camera-card">
                    <div class="camera-preview-dash">
                        <span class="live-tag"><i class="fas fa-circle"></i> <?= $c['actif']?'LIVE':'OFF' ?></span>
                        <div class="offline-preview" style="aspect-ratio:16/10;">
                            <div class="offline-placeholder"><i class="fas fa-video"></i></div>
                        </div>
                    </div>
                    <div class="camera-card-body">
                        <h4><?= e($c['nom']) ?></h4>
                        <p><i class="fas fa-check-circle text-green"></i> <?= e($c['type']) ?> · <?= e($c['qualite']) ?></p>
                        <div class="camera-card-actions">
                            <a href="live.php?camera=<?= $c['id'] ?>" class="btn-dash-primary small"><i class="fas fa-play me-1"></i> LIVE</a>
                            <a href="replay.php?camera=<?= $c['id'] ?>" class="btn-dash-secondary small"><i class="fas fa-clock-rotate-left me-1"></i> REPLAY</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; endif; ?>
            </div>
        </div>
    </main>
</div>
