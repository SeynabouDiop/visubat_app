<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$cameras = $pdo->query(
    'SELECT c.*, n.nom AS niveau_nom, s.nom AS site_nom
     FROM cameras c
     JOIN niveaux n ON n.id = c.niveau_id
     JOIN sites s ON s.id = n.site_id
     ORDER BY s.nom, n.ordre, c.nom'
)->fetchAll();

$success = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$csrf = genererTokenCsrf();
$pageTitle = 'Caméras';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center">
                <div><h1>Caméras</h1><p>Gérez le parc de caméras par site et par niveau.</p></div>
                <a href="creer.php" class="btn-dash-primary"><i class="fas fa-plus me-2"></i>Nouvelle caméra</a>
            </div>
            <?php if ($success): ?><div class="alert alert-success" style="border-radius:14px;"><?= e($success) ?></div><?php endif; ?>
            <div class="dash-panel">
                <div class="table-responsive">
                    <table class="dash-table">
                        <thead>
                            <tr><th>Nom</th><th>Site / Niveau</th><th>Type</th><th>Qualité</th><th>Statut</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php if (!$cameras): ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">Aucune caméra.</td></tr>
                        <?php else: foreach ($cameras as $c): ?>
                            <tr>
                                <td><strong><?= e($c['nom']) ?></strong></td>
                                <td><?= e($c['site_nom']) ?><br><small><?= e($c['niveau_nom']) ?></small></td>
                                <td><?= e($c['type']) ?></td>
                                <td><?= e($c['qualite']) ?></td>
                                <td>
                                    <span class="status-badge <?= $c['actif']?'active':'warning' ?>">
                                        <?= $c['actif']?'Active':'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="modifier.php?id=<?= $c['id'] ?>" class="btn-icon" title="Modifier"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="supprimer.php" style="display:inline;"
                                          onsubmit="return confirm('Supprimer cette caméra et tous ses enregistrements ?');">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                        <button type="submit" class="btn-icon danger" title="Supprimer"><i class="fas fa-trash"></i></button>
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
