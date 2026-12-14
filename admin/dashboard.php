<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerAdmin();

// Récupération des stats
$stats = [
    'sites'   => compter($pdo, 'sites'),
    'cameras' => compter($pdo, 'cameras', 'actif = 1'),
    'clients' => compter($pdo, 'utilisateurs_finaux'),
    'alertes' => compter($pdo, 'alertes', 'lu = 0'),
];

// Dernières activités (accès vidéo)
$dernieresVues = $pdo->query(
    'SELECT a.date_acces, a.mode, c.nom AS camera, CONCAT(u.prenom, " ", u.nom) AS utilisateur
     FROM acces_videos a
     JOIN cameras c ON c.id = a.camera_id
     JOIN utilisateurs_finaux u ON u.id = a.utilisateur_id
     ORDER BY a.date_acces DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Vue d\'ensemble';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <main class="dashboard-main">
        <?php include __DIR__ . '/_topbar.php'; ?>

        <div class="dashboard-content">
            <div class="dash-page-title">
                <h1>Vue d'ensemble</h1>
                <p>Tableau de bord administrateur · DIGIPLANIT</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-building"></i></div>
                    <div>
                        <span class="stat-label">Sites actifs</span>
                        <strong class="stat-value"><?= $stats['sites'] ?></strong>
                        <span class="stat-trend up"><i class="fas fa-arrow-up"></i> temps réel</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-video"></i></div>
                    <div>
                        <span class="stat-label">Caméras en ligne</span>
                        <strong class="stat-value"><?= $stats['cameras'] ?></strong>
                        <span class="stat-trend up"><i class="fas fa-arrow-up"></i> temps réel</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-users"></i></div>
                    <div>
                        <span class="stat-label">Clients finaux</span>
                        <strong class="stat-value"><?= $stats['clients'] ?></strong>
                        <span class="stat-trend up"><i class="fas fa-arrow-up"></i> temps réel</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-triangle-exclamation"></i></div>
                    <div>
                        <span class="stat-label">Alertes</span>
                        <strong class="stat-value"><?= $stats['alertes'] ?></strong>
                        <span class="stat-trend down">non lues</span>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-lg-8">
                    <div class="dash-panel h-100">
                        <div class="panel-header">
                            <h3><i class="fas fa-chart-line me-2"></i>Activité des 7 derniers jours</h3>
                            <span class="panel-badge">Temps réel</span>
                        </div>
                        <div class="chart-placeholder">
                            <div class="chart-bars">
                                <div class="bar" style="height: 40%"><span>Lun</span></div>
                                <div class="bar" style="height: 65%"><span>Mar</span></div>
                                <div class="bar" style="height: 50%"><span>Mer</span></div>
                                <div class="bar" style="height: 80%"><span>Jeu</span></div>
                                <div class="bar" style="height: 70%"><span>Ven</span></div>
                                <div class="bar" style="height: 90%"><span>Sam</span></div>
                                <div class="bar" style="height: 60%"><span>Dim</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="dash-panel h-100">
                        <div class="panel-header">
                            <h3><i class="fas fa-bolt me-2"></i>Activité récente</h3>
                        </div>
                        <div class="activity-feed">
                            <?php if (!$dernieresVues): ?>
                                <p class="text-muted small">Aucune activité pour le moment.</p>
                            <?php else: foreach ($dernieresVues as $v): ?>
                                <div class="activity-item">
                                    <div class="activity-dot <?= $v['mode']==='live'?'orange':'blue' ?>"></div>
                                    <div>
                                        <strong><?= e($v['utilisateur']) ?></strong> a regardé <strong><?= e($v['camera']) ?></strong> en <?= strtoupper(e($v['mode'])) ?>
                                        <br><small><?= e($v['date_acces']) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
