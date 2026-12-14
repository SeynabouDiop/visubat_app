<?php
require_once __DIR__ . '/components/fonctions.php';
$pageTitle = 'VISUBAT · Workflow';
$bodyClass = 'page-workflow';
include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

<!-- ===================== HEADER ===================== -->
<section class="page-header">
    <div class="container">
        <span class="section-kicker">Workflow</span>
        <h1 class="page-title">Comment fonctionne <span class="gradient-text">VISUBAT</span> ?</h1>
        <p class="page-lead">
            De l'installation des caméras à la visualisation par le client final,
            voici le parcours complet en quelques étapes simples.
        </p>
    </div>
</section>

<!-- ===================== TIMELINE ===================== -->
<section class="section-timeline">
    <div class="container">
        <div class="timeline">
            <?php
            $steps = [
                [
                    'title' => 'Installation des caméras',
                    'desc'  => 'L\'équipe technique DIGIPLANIT installe et configure les caméras sur le site, en choisissant les meilleurs angles et types de caméras.',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Création du site et des niveaux',
                    'desc'  => 'L\'administrateur crée le site dans le back-office, puis ajoute les niveaux (RDC, Étage 1...) et lie chaque caméra au bon niveau.',
                    'color' => 'orange'
                ],
                [
                    'title' => 'Création des clients finaux',
                    'desc'  => 'Chaque propriétaire reçoit un compte personnel avec accès à son site et éventuellement à son niveau spécifique.',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Connexion du client',
                    'desc'  => 'Le client se connecte à son espace sécurisé avec son email et son mot de passe.',
                    'color' => 'orange'
                ],
                [
                    'title' => 'Sélection du site',
                    'desc'  => 'La plateforme présente au client son ou ses sites de chantier. Il choisit celui qu\'il souhaite visualiser.',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Sélection du niveau',
                    'desc'  => 'Le client choisit le niveau (étage, bloc, phase) qu\'il souhaite observer.',
                    'color' => 'orange'
                ],
                [
                    'title' => 'Sélection de la caméra et du mode',
                    'desc'  => 'Il choisit une caméra et le mode de visualisation : LIVE (direct) ou REPLAY (différé).',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Visualisation',
                    'desc'  => 'En LIVE, le flux s\'affiche immédiatement. En REPLAY, il choisit la date et l\'heure à consulter.',
                    'color' => 'orange'
                ],
            ];
            foreach ($steps as $i => $s):
                $side = $i % 2 === 0 ? 'left' : 'right';
            ?>
                <div class="tl-item <?= $side ?>">
                    <div class="tl-dot <?= $s['color'] === 'orange' ? 'orange' : '' ?>"><?= $i + 1 ?></div>
                    <div class="tl-card">
                        <h4><?= htmlspecialchars($s['title']) ?></h4>
                        <p><?= htmlspecialchars($s['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== RÉSUMÉ ===================== -->
<section class="section-resume">
    <div class="container">
        <div class="resume-bar">
            <div class="resume-item"><i class="fas fa-sign-in-alt"></i><span>Connexion</span></div>
            <span class="resume-arrow"><i class="fas fa-arrow-right"></i></span>
            <div class="resume-item"><i class="fas fa-building"></i><span>Site</span></div>
            <span class="resume-arrow"><i class="fas fa-arrow-right"></i></span>
            <div class="resume-item"><i class="fas fa-layer-group"></i><span>Niveau</span></div>
            <span class="resume-arrow"><i class="fas fa-arrow-right"></i></span>
            <div class="resume-item"><i class="fas fa-video"></i><span>Caméra</span></div>
            <span class="resume-arrow"><i class="fas fa-arrow-right"></i></span>
            <div class="resume-item"><i class="fas fa-play"></i><span><span class="mode-pill live">LIVE</span></span></div>
            <span class="resume-arrow"><i class="fas fa-arrow-right"></i></span>
            <div class="resume-item"><i class="fas fa-clock-rotate-left"></i><span><span class="mode-pill replay">REPLAY</span></span></div>
        </div>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="section-cta-home">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Prêt à essayer ?</h2>
                <p>Connectez-vous à votre espace client.</p>
            </div>
            <a href="/client/connexion.php" class="btn-hero-primary">
                <i class="fas fa-arrow-right me-2"></i>Accéder à mon espace
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/components/footer.php'; ?>
