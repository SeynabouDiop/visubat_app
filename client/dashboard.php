<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerClient();

// Infos du site
$stmt = $pdo->prepare('SELECT * FROM sites WHERE id = ?');
$stmt->execute([$_SESSION['client_site_id']]);
$site = $stmt->fetch();

// Stats (Caméras du site)
$stmtCam = $pdo->prepare(
    'SELECT COUNT(*) FROM cameras c JOIN niveaux n ON n.id = c.niveau_id WHERE n.site_id = ?'
);
$stmtCam->execute([$_SESSION['client_site_id']]);
$totalCameras = (int)$stmtCam->fetchColumn();

$stmtOnline = $pdo->prepare(
    'SELECT COUNT(*) FROM cameras c JOIN niveaux n ON n.id = c.niveau_id WHERE n.site_id = ? AND c.actif = 1'
);
$stmtOnline->execute([$_SESSION['client_site_id']]);
$camerasEnLigne = (int)$stmtOnline->fetchColumn();

// Activité récente (5 dernières)
$stmtAct = $pdo->prepare(
    'SELECT a.date_acces, a.mode, c.nom AS camera FROM acces_videos a
     JOIN cameras c ON c.id = a.camera_id
     WHERE a.utilisateur_id = ? ORDER BY a.date_acces DESC LIMIT 5'
);
$stmtAct->execute([$_SESSION['client_id']]);
$activites = $stmtAct->fetchAll();

$pageTitle = 'Mon tableau de bord';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <main class="dashboard-main">
        <?php include __DIR__ . '/_topbar.php'; ?>

        <div class="dashboard-content">
            <div class="dash-page-title">
                <h1>Bonjour, <?= e($_SESSION['client_prenom']) ?> 👋</h1>
                <p>Voici l'état de votre chantier aujourd'hui.</p>
            </div>

            <!-- HERO CLIENT -->
            <div class="client-hero-card">
                <div class="client-hero-left">
                    <span class="client-site-tag"><i class="fas fa-location-dot"></i> <?= e($site['nom']) ?> · <?= e($site['ville']) ?></span>
                    <h2>Votre chantier avance !</h2>
                    <p>Progression globale estimée à <strong>68%</strong>. Dernière mise à jour il y a quelques minutes.</p>
                    <div class="progress-wrap">
                        <div class="progress-bar-custom"><div class="progress-fill" style="width: 68%"></div></div>
                        <span>68%</span>
                    </div>
                    <div class="client-hero-actions">
                        <a href="client/live.php" class="btn-hero-primary"><i class="fas fa-play me-2"></i>Voir en direct</a>
                        <a href="client/replay.php" class="btn-hero-secondary"><i class="fas fa-clock-rotate-left me-2"></i>Replay</a>
                    </div>
                </div>
                <div class="client-hero-right">
                    <div class="mini-camera">
                        <span class="live-tag"><i class="fas fa-circle"></i> APERÇU</span>
                        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=500&q=70" alt="Chantier">
                    </div>
                </div>
            </div>

            <!-- STATS -->
            <div class="stats-grid mt-4">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-video"></i></div>
                    <div>
                        <span class="stat-label">Caméras disponibles</span>
                        <strong class="stat-value"><?= $totalCameras ?></strong>
                        <span class="stat-trend up"><i class="fas fa-circle" style="font-size:0.5rem;"></i> <?= $camerasEnLigne ?> en ligne</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-layer-group"></i></div>
                    <div>
                        <span class="stat-label">Site</span>
                        <strong class="stat-value" style="font-size:1.2rem;"><?= e($site['nom']) ?></strong>
                        <span class="stat-trend"><?= e($site['ville']) ?></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-clock-rotate-left"></i></div>
                    <div>
                        <span class="stat-label">Consultations</span>
                        <strong class="stat-value"><?= count($activites) ?></strong>
                        <span class="stat-trend up">récemment</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-bell"></i></div>
                    <div>
                        <span class="stat-label">Alertes</span>
                        <strong class="stat-value"><?= $nbAlertes ?></strong>
                        <span class="stat-trend down">non lues</span>
                    </div>
                </div>
            </div>

            <!-- ACTIVITE & PROCHAINES ETAPES -->
            <div class="row g-4 mt-2">
                <div class="col-lg-7">
                    <div class="dash-panel h-100">
                        <div class="panel-header"><h3><i class="fas fa-bolt me-2"></i>Mon activité récente</h3></div>
                        <div class="activity-feed">
                            <?php if (!$activites): ?>
                                <p class="text-muted small">Vous n'avez pas encore consulté de vidéo.</p>
                            <?php else: foreach ($activites as $act): ?>
                                <div class="activity-item">
                                    <div class="activity-dot <?= $act['mode']==='live'?'orange':'blue' ?>"></div>
                                    <div>
                                        Vous avez regardé <strong><?= e($act['camera']) ?></strong> en <?= strtoupper(e($act['mode'])) ?>
                                        <br><small><?= e($act['date_acces']) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="dash-panel h-100">
                        <div class="panel-header"><h3><i class="fas fa-calendar-days me-2"></i>Prochaines étapes</h3></div>
                        <div class="timeline-mini">
                            <div class="tm-item"><span class="tm-dot done"></span><div><strong>Fondations</strong><br><small>Terminé</small></div></div>
                            <div class="tm-item"><span class="tm-dot current"></span><div><strong>Élévation murs</strong><br><small>En cours</small></div></div>
                            <div class="tm-item"><span class="tm-dot"></span><div><strong>Toiture</strong><br><small>À venir</small></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
