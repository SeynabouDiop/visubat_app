<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

// ==========================================
// TRAITEMENT DES ACTIONS (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCsrf($_POST['csrf'] ?? null)) {
    $action = $_POST['action'] ?? '';

    if ($action === 'lire' && !empty($_POST['id'])) {
        // Marquer une seule alerte comme lue
        $pdo->prepare('UPDATE alertes SET lu = 1 WHERE id = ?')->execute([(int)$_POST['id']]);
        $_SESSION['flash'] = "L'alerte a été marquée comme lue.";
        
    } elseif ($action === 'lire_tout') {
        // Marquer toutes les alertes comme lues
        $pdo->exec('UPDATE alertes SET lu = 1');
        $_SESSION['flash'] = "Toutes les alertes ont été marquées comme lues.";
    }

    // Redirection pour éviter le renvoi du formulaire (F5)
    header('Location: ' . BASE_URL . 'admin/alertes/index.php');
    exit;
}

// ==========================================
// RÉCUPÉRATION DES DONNÉES
// ==========================================
// On récupère les alertes avec le nom de la caméra et du site associés
$alertes = $pdo->query(
    'SELECT a.*, c.nom AS camera_nom, s.nom AS site_nom
     FROM alertes a
     JOIN cameras c ON c.id = a.camera_id
     JOIN niveaux n ON n.id = c.niveau_id
     JOIN sites s ON s.id = n.site_id
     ORDER BY a.lu ASC, a.date_alerte DESC'
)->fetchAll();

$success = $_SESSION['flash'] ?? null; 
unset($_SESSION['flash']);
$csrf = genererTokenCsrf();

$pageTitle = 'Alertes';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../../components/header.php';
?>

<div class="page-dashboard">
    <!-- SIDEBAR -->
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    
    <main class="dashboard-main">
        <!-- TOPBAR -->
        <?php include __DIR__ . '/../_topbar.php'; ?>

        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1>Alertes</h1>
                    <p>Suivez les événements et incidents sur les chantiers</p>
                </div>
                
                <!-- Bouton "Tout marquer lu" -->
                <?php if (count($alertes) > 0): ?>
                    <form method="POST">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="lire_tout">
                        <button type="submit" class="btn-dash-secondary">
                            <i class="fas fa-check-double me-2"></i>Tout marquer comme lu
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Message de confirmation -->
            <?php if ($success): ?>
                <div class="alert alert-success" style="border-radius:14px;">
                    <i class="fas fa-check-circle me-2"></i><?= e($success) ?>
                </div>
            <?php endif; ?>

            <!-- Liste des alertes -->
            <div class="dash-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-bell me-2"></i>Toutes les alertes (<?= count($alertes) ?>)</h3>
                </div>
                
                <div class="alert-list">
                    <?php if (!$alertes): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-bell-slash fa-3x mb-3" style="opacity:0.3;"></i>
                            <h5>Aucune alerte</h5>
                            <p class="small mb-0">Aucun incident n'a été signalé pour le moment.</p>
                        </div>
                    <?php else: foreach ($alertes as $a): ?>
                        
                        <?php 
                        // Détermination de l'icône et de la couleur selon le type d'alerte
                        $icon = 'fa-circle-info';
                        $color = 'blue';
                        if ($a['type'] === 'mouvement') {
                            $icon = 'fa-person-running';
                            $color = 'orange';
                        } elseif ($a['type'] === 'hors_ligne') {
                            $icon = 'fa-plug-circle-xmark';
                            $color = 'red';
                        }
                        ?>

                        <div class="alert-item <?= $a['lu'] ? '' : 'unread' ?>">
                            <div class="alert-icon <?= $color ?>">
                                <i class="fas <?= $icon ?>"></i>
                            </div>
                            
                            <div class="alert-content">
                                <strong><?= e($a['camera_nom']) ?> · <?= e($a['site_nom']) ?></strong>
                                <p><?= e($a['message']) ?></p>
                                <small><i class="fas fa-clock me-1"></i> <?= date('d/m/Y à H:i', strtotime($a['date_alerte'])) ?></small>
                            </div>
                            
                            <!-- Bouton pour marquer UNE alerte comme lue -->
                            <?php if (!$a['lu']): ?>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="alert-badge">Nouveau</span>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="action" value="lire">
                                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                        <button type="submit" class="btn-icon success" title="Marquer comme lu">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
