<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="d-flex align-items-center gap-2 text-decoration-none">
            <!-- UTILISATION DE BASE_URL POUR L'IMAGE -->
            <img src="<?= BASE_URL ?>img/logo.png" alt="VISUBAT" height="38" class="logo-img">
        </a>
        <button class="sidebar-close d-lg-none" onclick="document.getElementById('sidebar').classList.remove('open')"><i class="fas fa-times"></i></button>
    </div>
    <nav class="sidebar-nav">
        <?php
        // Détection de la page active
        $current = basename($_SERVER['PHP_SELF']);
        ?>
        
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="sidebar-link <?= $current==='dashboard.php'?'active':'' ?>">
            <i class="fas fa-chart-pie"></i><span>Vue d'ensemble</span>
        </a>
        <a href="<?= BASE_URL ?>admin/sites/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/sites/') !== false ?'active':'' ?>">
            <i class="fas fa-building"></i><span>Sites & Chantiers</span>
        </a>
        <a href="<?= BASE_URL ?>admin/niveaux/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/niveaux/') !== false ?'active':'' ?>">
            <i class="fas fa-layer-group"></i><span>Niveaux</span>
        </a>
        <a href="<?= BASE_URL ?>admin/cameras/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/cameras/') !== false ?'active':'' ?>">
            <i class="fas fa-video"></i><span>Caméras</span>
        </a>
        <a href="<?= BASE_URL ?>admin/clients/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/clients/') !== false ?'active':'' ?>">
            <i class="fas fa-users"></i><span>Clients finaux</span>
        </a>
        <a href="<?= BASE_URL ?>admin/utilisateurs/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/utilisateurs/') !== false ?'active':'' ?>">
            <i class="fas fa-user-shield"></i><span>Administrateurs</span>
        </a>
        <a href="<?= BASE_URL ?>admin/alertes/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/alertes/') !== false ?'active':'' ?>">
            <i class="fas fa-bell"></i><span>Alertes</span>
        </a>
        <a href="<?= BASE_URL ?>admin/acces/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'], '/acces/') !== false ?'active':'' ?>">
            <i class="fas fa-list-check"></i><span>Journal d'accès</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="admin-avatar"><i class="fas fa-user-shield"></i></div>
            <div class="admin-info">
                <strong><?= e($_SESSION['admin_prenom'] ?? 'Admin') ?></strong>
                <span><?= e($_SESSION['admin_role'] ?? '') ?></span>
            </div>
        </div>
        <a href="<?= BASE_URL ?>admin/deconnexion.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</aside>