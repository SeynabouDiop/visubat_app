<?php 
// Récupérer le nombre d'alertes non lues pour ce client
$stmtAlerte = $pdo->prepare(
    'SELECT COUNT(*) FROM alertes a 
     JOIN cameras c ON c.id = a.camera_id 
     JOIN niveaux n ON n.id = c.niveau_id 
     WHERE n.site_id = ? AND a.lu = 0'
);
$stmtAlerte->execute([$_SESSION['client_site_id']]);
$nbAlertes = (int)$stmtAlerte->fetchColumn();
?>
<header class="dashboard-topbar">
    <button class="menu-toggle d-lg-none" onclick="document.getElementById('sidebar').classList.add('open')"><i class="fas fa-bars"></i></button>
    
    <div class="topbar-search"><i class="fas fa-search"></i><input type="text" placeholder="Rechercher..."></div>
    
    <div class="topbar-actions">
        <a href="client/alertes.php" class="topbar-icon-btn text-decoration-none">
            <i class="fas fa-bell"></i>
            <?php if ($nbAlertes > 0): ?>
                <span class="notif-badge"><?= $nbAlertes ?></span>
            <?php endif; ?>
        </a>
        <div class="topbar-user">
            <div class="admin-avatar small client-avatar"><i class="fas fa-user"></i></div>
            <span><?= e($_SESSION['client_prenom']) ?></span>
        </div>
    </div>
</header>