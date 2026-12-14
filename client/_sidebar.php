<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>client/dashboard.php" class="d-flex align-items-center gap-2 text-decoration-none">
            <!-- LOGO AVEC BASE_URL -->
            <img src="<?= BASE_URL ?>img/logo.png" alt="VISUBAT" height="38" class="logo-img">
        </a>
        <button class="sidebar-close d-lg-none" onclick="document.getElementById('sidebar').classList.remove('open')"><i class="fas fa-times"></i></button>
    </div>
    
    <nav class="sidebar-nav">
        <?php
        // Détection de la page active pour le client
        $current = basename($_SERVER['PHP_SELF']);
        ?>
        
        <a href="<?= BASE_URL ?>client/dashboard.php" class="sidebar-link <?= $current==='dashboard.php'?'active':'' ?>">
            <i class="fas fa-house"></i><span>Mon tableau de bord</span>
        </a>
        <a href="<?= BASE_URL ?>client/live.php" class="sidebar-link <?= $current==='live.php'?'active':'' ?>">
            <i class="fas fa-tower-broadcast"></i><span>Visualisation LIVE</span>
        </a>
        <a href="<?= BASE_URL ?>client/replay.php" class="sidebar-link <?= $current==='replay.php'?'active':'' ?>">
            <i class="fas fa-clock-rotate-left"></i><span>Replay</span>
        </a>
        <a href="<?= BASE_URL ?>client/alertes.php" class="sidebar-link <?= $current==='alertes.php'?'active':'' ?>">
            <i class="fas fa-bell"></i><span>Alertes</span>
        </a>
        <a href="<?= BASE_URL ?>client/profil.php" class="sidebar-link <?= $current==='profil.php'?'active':'' ?>">
            <i class="fas fa-user"></i><span>Mon profil</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <div class="admin-profile">
            <!-- On utilise la classe client-avatar pour la couleur orange -->
            <div class="admin-avatar client-avatar"><i class="fas fa-user"></i></div>
            <div class="admin-info">
                <strong><?= e($_SESSION['client_prenom'] ?? 'Client') ?></strong>
                <span>Espace client</span>
            </div>
        </div>
        <a href="<?= BASE_URL ?>client/deconnexion.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</aside>