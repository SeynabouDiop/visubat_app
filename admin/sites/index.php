<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$sites = $pdo->query(
    'SELECT s.*, a.prenom, a.nom AS admin_nom
     FROM sites s LEFT JOIN administrateurs a ON a.id = s.admin_site_id
     ORDER BY s.date_creation DESC'
)->fetchAll();

$success = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$csrf = genererTokenCsrf();
$pageTitle = 'Sites';
include __DIR__ . '/../../components/header.php';
?>

<div class="page-dashboard">
    <!-- Sidebar (même que dashboard) -->
    <?php include __DIR__ . '/../_sidebar.php'; ?>

    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        
        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center">
                <div><h1>Sites de chantier</h1><p>Gérez les sites de construction.</p></div>
                <a href="creer.php" class="btn-dash-primary"><i class="fas fa-plus me-2"></i>Nouveau site</a>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success" style="border-radius:14px;"><?= e($success) ?></div>
            <?php endif; ?>

            <div class="dash-panel">
                <div class="table-responsive">
                    <table class="dash-table">
                        <thead><tr><th>Nom</th><th>Ville</th><th>Admin</th><th>Date</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php if (!$sites): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Aucun site. Créez le premier.</td></tr>
                        <?php else: foreach ($sites as $s): ?>
                            <tr>
                                <td><strong><?= e($s['nom']) ?></strong><br><small><?= e($s['adresse']) ?></small></td>
                                <td><?= e($s['ville']) ?></td>
                                <td><?= $s['admin_site_id'] ? e($s['prenom'].' '.$s['admin_nom']) : '<span class="text-muted">DIGIPLANIT</span>' ?></td>
                                <td><small><?= e($s['date_creation']) ?></small></td>
                                <td>
                                    <a href="modifier.php?id=<?= $s['id'] ?>" class="btn-icon" title="Modifier"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="supprimer.php" style="display:inline;"
                                          onsubmit="return confirm('Supprimer ce site et tous ses niveaux/caméras ?');">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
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

