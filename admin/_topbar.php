<header class="dashboard-topbar">
    <button class="menu-toggle d-lg-none" onclick="document.getElementById('sidebar').classList.add('open')"><i class="fas fa-bars"></i></button>
    
    <div class="topbar-search">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Rechercher un site, une caméra...">
    </div>
    
    <div class="topbar-actions">
        <button class="topbar-icon-btn">
            <i class="fas fa-bell"></i>
            <span class="notif-badge">3</span>
        </button>
        <div class="topbar-user">
            <div class="admin-avatar small"><i class="fas fa-user-shield"></i></div>
            <span><?= e($_SESSION['admin_prenom'] ?? 'Admin') ?></span>
        </div>
    </div>
</header>