<?php
$page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="img/logo.png" alt="VISUBAT" height="48" class="logo-img">
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <i class="fas fa-bars" style="color:var(--bleu-marine);font-size:1.4rem;"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item"><a class="nav-link <?= $page === 'index.php' ? 'active' : '' ?>" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link <?= $page === 'fonctionnalites.php' ? 'active' : '' ?>" href="fonctionnalites.php">Fonctionnalités</a></li>
                <li class="nav-item"><a class="nav-link <?= $page === 'workflow.php' ? 'active' : '' ?>" href="workflow.php">Workflow</a></li>
                <li class="nav-item"><a class="nav-link <?= $page === 'avantages.php' ? 'active' : '' ?>" href="avantages.php">Avantages</a></li>
                <li class="nav-item"><a class="nav-link <?= $page === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a></li>
            </ul>
            <a href="client/connexion.php" class="btn btn-connect"><i class="fas fa-user-circle me-2"></i>Espace client</a>
        </div>
    </div>
</nav>