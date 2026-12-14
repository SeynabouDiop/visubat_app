<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$niveaux = $pdo->query(
    'SELECT n.*, s.nom AS site_nom,
            (SELECT COUNT(*) FROM cameras c WHERE c.niveau_id = n.id) AS nb_cams
     FROM niveaux n JOIN sites s ON s.id = n.site_id
     ORDER BY s.nom, n.ordre, n.nom'
)->fetchAll();

$success = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$csrf = genererTokenCsrf();
$pageTitle = 'Niveaux';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center">
                <div><h1>Niveaux</h1><p>Gérez les étages et blocs de chaque site.</p></div>
                <a href="creer.php" class="btn-dash-primary"><i class="fas fa-plus me-2"></i>Nouveau niveau</a>
            </div>
            <?php if ($success): ?><div class="alert alert-success" style="border-radius:14px;"><?= e($success) ?></div><?php endif; ?>
            <div class="dash-panel">
                <div class="table-responsive">
                    <table class="dash-table">
                        <thead><tr><th>Site</th><th>Niveau</th><th>Ordre</th><th>Caméras</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php if (!$niveaux): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Aucun niveau. Créez le premier.</td></tr>
                        <?php else: foreach ($niveaux as $n): ?>
                            <tr>
                                <td><?= e($n['site_nom']) ?></td>
                                <td><strong><?= e($n['nom']) ?></strong></td>
                                <td><?= (int)$n['ordre'] ?></td>
                                <td><?= (int)$n['nb_cams'] ?></td>
                                <td>
                                    <a href="modifier.php?id=<?= $n['id'] ?>" class="btn-icon" title="Modifier"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="supprimer.php" style="display:inline;"
                                          onsubmit="return confirm('Supprimer ce niveau et toutes ses caméras ?');">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= $n['id'] ?>">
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
