<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

$users = $pdo->query('SELECT * FROM administrateurs ORDER BY date_creation DESC')->fetchAll();
$success = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$csrf = genererTokenCsrf();
$pageTitle = 'Administrateurs';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    <main class="dashboard-main">
        <?php include __DIR__ . '/../_topbar.php'; ?>
        <div class="dashboard-content">
            <div class="dash-page-title d-flex justify-content-between align-items-center">
                <div><h1>Administrateurs</h1><p>Comptes back-office (DIGIPLANIT + promoteurs).</p></div>
                <a href="creer.php" class="btn-dash-primary"><i class="fas fa-plus me-2"></i>Nouvel admin</a>
            </div>
            <?php if ($success): ?><div class="alert alert-success" style="border-radius:14px;"><?= e($success) ?></div><?php endif; ?>
            <div class="dash-panel">
                <div class="table-responsive">
                    <table class="dash-table">
                        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Date création</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><strong><?= e($u['prenom'].' '.$u['nom']) ?></strong></td>
                                <td><?= e($u['email']) ?></td>
                                <td>
                                    <span class="role-tag <?= $u['role']==='promoteur'?'promoteur':'admin' ?>">
                                        <?= e($u['role']) ?>
                                    </span>
                                </td>
                                <td><small><?= e($u['date_creation']) ?></small></td>
                                <td>
                                    <a href="modifier.php?id=<?= $u['id'] ?>" class="btn-icon" title="Modifier">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <?php if ((int)$u['id'] !== (int)$_SESSION['admin_id']): ?>
                                        <form method="POST" action="supprimer.php" style="display:inline;"
                                              onsubmit="return confirm('Supprimer ce compte administrateur ?');">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <button type="submit" class="btn-icon danger" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn-icon" disabled title="Vous ne pouvez pas supprimer votre propre compte">
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

