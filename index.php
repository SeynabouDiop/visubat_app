<?php
require_once __DIR__ . '/components/fonctions.php';
$pageTitle = 'VISUBAT · Suivi de chantier immobilier';
$bodyClass = 'page-home';
include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

<!-- ===================== HERO ===================== -->
<section class="hero-home">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-tag"><span class="dot"></span> Suivi de chantier en temps réel</span>
                <h1 class="hero-title">Visualisez votre chantier <span class="gradient-text">où que vous soyez</span></h1>
                <p class="hero-text mb-4">
                    VISUBAT vous permet de suivre en direct ou en différé l'avancement
                    de votre villa ou appartement, grâce à un réseau de caméras installées
                    sur le site par DIGIPLANIT.
                </p>
                <div class="d-flex gap-3 mb-5 flex-wrap">
                    <a href="/client/connexion.php" class="btn-hero-primary">
                        <i class="fas fa-play me-2"></i>Accéder à mon chantier
                    </a>
                    <a href="fonctionnalites.php" class="btn-hero-secondary">
                        <i class="fas fa-circle-info me-2"></i>En savoir plus
                    </a>
                </div>
                <div class="hero-stats">
                    <div><strong>24/7</strong><span>Surveillance continue</span></div>
                    <div><strong>LIVE</strong><span>Flux en temps réel</span></div>
                    <div><strong>REPLAY</strong><span>Historique vidéo</span></div>
                </div>
            </div>
            <div class="col-lg-6 hero-visual">
                <div class="camera-frame">
                    <span class="live-tag"><i class="fas fa-circle"></i> LIVE</span>
                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=800&q=70" alt="Chantier">
                    <div class="camera-meta">
                        <span><i class="fas fa-video"></i> Caméra 01 · Vue générale</span>
                        <span><i class="fas fa-location-dot"></i> Dakar</span>
                    </div>
                </div>
                <div class="floating-chip chip-1"><i class="fas fa-check-circle"></i> Étape validée</div>
                <div class="floating-chip chip-2"><i class="fas fa-bell"></i> 3 alertes</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== APERÇU FONCTIONNALITÉS ===================== -->
<section class="section-home-bento">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Fonctionnalités</span>
            <h2 class="section-title">Tout ce qu'il faut pour <span class="gradient-text">suivre votre chantier</span></h2>
        </div>
        <div class="bento-grid">
            <div class="bento-card bento-lg">
                <div class="bento-icon"><i class="fas fa-video"></i></div>
                <h3>Visualisation LIVE & REPLAY</h3>
                <p>Choisissez votre site, votre niveau, votre caméra et le mode de visualisation : en temps réel ou en différé selon la date et l'heure.</p>
                <ul class="bento-list">
                    <li><i class="fas fa-check"></i> Accès sécurisé par identifiant</li>
                    <li><i class="fas fa-check"></i> Sélection du niveau (étage)</li>
                    <li><i class="fas fa-check"></i> Historique complet des vidéos</li>
                </ul>
                <a href="fonctionnalites.php" class="bento-link">Voir toutes les fonctionnalités <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="bento-card bento-orange">
                <div class="bento-icon"><i class="fas fa-shield-halved"></i></div>
                <h3>Sécurité maximale</h3>
                <p>Vos accès sont protégés. Chaque consultation est journalisée (IP, caméra, date).</p>
            </div>
            <div class="bento-card bento-sm">
                <div class="bento-icon small"><i class="fas fa-bell"></i></div>
                <h4>Alertes automatiques</h4>
                <p>Détection de mouvement, caméra hors ligne.</p>
            </div>
            <div class="bento-card bento-sm bento-orange-soft">
                <div class="bento-icon small"><i class="fas fa-mobile-screen"></i></div>
                <h4>Multi-support</h4>
                <p>Ordinateur, tablette ou smartphone.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CTA FINAL ===================== -->
<section class="section-cta-home">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Prêt à suivre votre chantier ?</h2>
                <p>Connectez-vous dès maintenant à votre espace client.</p>
            </div>
            <a href="/client/connexion.php" class="btn-hero-primary">
                <i class="fas fa-arrow-right me-2"></i>Accéder à mon espace
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/components/footer.php'; ?>
