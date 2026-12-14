<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$clients = $pdo->query(
    'SELECT u.*, s.nom AS site_nom, n.nom AS niveau_nom
     FROM utilisateurs_finaux u
     JOIN sites s ON s.id = u.site_id
     LEFT JOIN niveaux n ON n.id = u.niveau_id
     ORDER BY u.date_creation DESC'
)->fetchAll();

$success = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$csrf = genererTokenCsrf();
$pageTitle = 'Clients finaux';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">

    <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center">
                <div><h1>Clients finaux</h1><p>Propriétaires de villa ou appartement.</p></div>
                <a href="creer.php" class="btn-dash-primary"><i class="fas fa-plus me-2"></i>Nouveau client</a>
            </div>
            <?php if ($success): ?><div class="alert alert-success" style="border-radius:14px;"><?= e($success) ?></div><?php endif; ?>
            <div class="dash-panel">
                <div class="table-responsive">
                    <table class="dash-table">
                        <thead><tr><th>Nom</th><th>Email</th><th>Site</th><th>Statut</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php if (!$clients): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Aucun client final.</td></tr>
                        <?php else: foreach ($clients as $c): ?>
                            <tr>
                                <td><strong><?= e($c['prenom'].' '.$c['nom']) ?></strong></td>
                                <td><?= e($c['email']) ?></td>
                                <td>
                                    <?= e($c['site_nom']) ?>
                                    <?= $c['niveau_nom'] ? '<br><small>'.e($c['niveau_nom']).'</small>' : '' ?>
                                </td>
                                <td>
                                    <span class="status-badge <?= $c['actif']?'active':'warning' ?>">
                                        <?= $c['actif']?'Actif':'Inactif' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="modifier.php?id=<?= $c['id'] ?>" class="btn-icon" title="Modifier">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="supprimer.php" style="display:inline;"
                                          onsubmit="return confirm('Supprimer ce client et tous ses accès ?');">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                        <button type="submit" class="btn-icon danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
