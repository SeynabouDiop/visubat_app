<?php
require_once __DIR__ . '/components/fonctions.php';
$pageTitle = 'VISUBAT · Fonctionnalités';
$bodyClass = 'page-features';
include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

<!-- ===================== HEADER ===================== -->
<section class="page-header">
    <div class="container">
        <span class="section-kicker">Fonctionnalités</span>
        <h1 class="page-title">Une plateforme <span class="gradient-text">complète</span> pour suivre votre chantier</h1>
        <p class="page-lead">
            De l'installation des caméras à la visualisation en direct ou en différé,
            VISUBAT couvre tous les aspects du suivi de chantier immobilier.
        </p>
    </div>
</section>

<!-- ===================== TABS ===================== -->
<section class="section-tabs">
    <div class="container">
        <div class="tabs-nav" role="tablist">
            <button class="tab-btn active" data-tab="tab-backoffice" role="tab">
                <i class="fas fa-gears me-2"></i>Back-office
            </button>
            <button class="tab-btn" data-tab="tab-frontoffice" role="tab">
                <i class="fas fa-display me-2"></i>Front-office
            </button>
            <button class="tab-btn" data-tab="tab-securite" role="tab">
                <i class="fas fa-shield-halved me-2"></i>Sécurité
            </button>
            <button class="tab-btn" data-tab="tab-technique" role="tab">
                <i class="fas fa-server me-2"></i>Technique
            </button>
        </div>

        <!-- ========== BACK-OFFICE ========== -->
        <div class="tab-panel active" id="tab-backoffice">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="panel-title">Back-office · Gestion technique</h2>
                    <p class="panel-text">
                        Un espace réservé aux administrateurs DIGIPLANIT et aux promoteurs
                        pour piloter l'ensemble de la flotte de caméras.
                    </p>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-video"></i></div>
                        <div>
                            <h5>Gestion de la flotte de caméras</h5>
                            <p>Ajout, modification et suppression de caméras fixes ou rotatives, avec choix de la qualité (HD / normale) et du mode d'enregistrement (continu / optimisé).</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-building"></i></div>
                        <div>
                            <h5>Gestion des sites et niveaux</h5>
                            <p>Organisez vos chantiers par site (villa, résidence, immeuble) et par niveau (RDC, étage, bloc).</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-users-gear"></i></div>
                        <div>
                            <h5>Gestion des utilisateurs</h5>
                            <p>Créez des administrateurs (DIGIPLANIT ou promoteurs) et des clients finaux, avec des droits d'accès précis par site et par niveau.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-chart-line"></i></div>
                        <div>
                            <h5>Tableau de bord</h5>
                            <p>Statistiques en temps réel : nombre de sites, caméras actives, alertes non lues, dernières consultations.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="visual-block visual-block-blue">
                        <i class="fas fa-gears big-icon"></i>
                        <div class="visual-lines">
                            <span></span><span></span><span></span>
                        </div>
                        <p class="text-center" style="color:#3E5478;font-size:.9rem;margin:0;">
                            Pilotage complet de votre infrastructure
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== FRONT-OFFICE ========== -->
        <div class="tab-panel" id="tab-frontoffice">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="panel-title">Front-office · Espace client</h2>
                    <p class="panel-text">
                        Vos clients finaux accèdent à un espace sécurisé pour visualiser
                        leur chantier à tout moment, depuis n'importe quel appareil.
                    </p>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-play"></i></div>
                        <div>
                            <h5>Visualisation LIVE</h5>
                            <p>Suivez votre chantier en temps réel grâce aux flux vidéo des caméras installées sur place.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-clock-rotate-left"></i></div>
                        <div>
                            <h5>Visualisation REPLAY</h5>
                            <p>Consultez les enregistrements en choisissant la date et l'heure exactes que vous souhaitez voir.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-bell"></i></div>
                        <div>
                            <h5>Alertes en temps réel</h5>
                            <p>Recevez des notifications en cas de mouvement détecté, de caméra hors ligne ou d'événement important.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-mobile-screen"></i></div>
                        <div>
                            <h5>Multi-support</h5>
                            <p>Interface responsive : ordinateur, tablette ou smartphone.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="visual-block visual-block-orange">
                        <i class="fas fa-display big-icon"></i>
                        <div class="visual-lines">
                            <span></span><span></span><span></span>
                        </div>
                        <p class="text-center" style="color:#3E5478;font-size:.9rem;margin:0;">
                            Votre chantier dans votre poche
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== SÉCURITÉ ========== -->
        <div class="tab-panel" id="tab-securite">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="panel-title">Sécurité · Priorité absolue</h2>
                    <p class="panel-text">
                        Nous avons fait de la sécurité le cœur de notre solution.
                        Toutes les données et tous les accès sont protégés.
                    </p>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-lock"></i></div>
                        <div>
                            <h5>Mots de passe chiffrés</h5>
                            <p>Tous les mots de passe sont hachés avec BCRYPT. Aucun mot de passe n'est stocké en clair.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-bug"></i></div>
                        <div>
                            <h5>Protection contre les injections SQL</h5>
                            <p>Toutes les requêtes utilisent des requêtes préparées PDO avec paramètres liés.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-code"></i></div>
                        <div>
                            <h5>Protection XSS</h5>
                            <p>Échappement systématique des données affichées avec htmlspecialchars().</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-fingerprint"></i></div>
                        <div>
                            <h5>Protection CSRF</h5>
                            <p>Chaque formulaire est protégé par un jeton CSRF unique vérifié côté serveur.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-clipboard-list"></i></div>
                        <div>
                            <h5>Journalisation complète</h5>
                            <p>Chaque consultation vidéo est enregistrée : utilisateur, caméra, mode, date et adresse IP.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="visual-block visual-block-blue">
                        <i class="fas fa-shield-halved big-icon"></i>
                        <div class="visual-lines">
                            <span></span><span></span><span></span>
                        </div>
                        <p class="text-center" style="color:#3E5478;font-size:.9rem;margin:0;">
                            Vos données en toute sécurité
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== TECHNIQUE ========== -->
        <div class="tab-panel" id="tab-technique">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="panel-title">Technique · Performance et fiabilité</h2>
                    <p class="panel-text">
                        Notre infrastructure est optimisée pour offrir la meilleure
                        expérience, même avec une connexion limitée.
                    </p>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-database"></i></div>
                        <div>
                            <h5>Stockage optimisé</h5>
                            <p>Gestion intelligente du stockage vidéo : compression, archivage, sauvegardes automatiques.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-bolt"></i></div>
                        <div>
                            <h5>Solutions hors-réseau</h5>
                            <p>Des solutions pour les sites sans électricité ou sans internet sont prévues.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon orange"><i class="fas fa-globe"></i></div>
                        <div>
                            <h5>Accessible partout</h5>
                            <p>Plateforme accessible depuis n'importe quel pays, à tout moment.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="fi-icon"><i class="fas fa-plug"></i></div>
                        <div>
                            <h5>Intégration web</h5>
                            <p>La plateforme peut s'intégrer dans le site web d'un promoteur immobilier.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="visual-block visual-block-orange">
                        <i class="fas fa-server big-icon"></i>
                        <div class="visual-lines">
                            <span></span><span></span><span></span>
                        </div>
                        <p class="text-center" style="color:#3E5478;font-size:.9rem;margin:0;">
                            Une infrastructure robuste
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="section-cta-home">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Une question sur nos fonctionnalités ?</h2>
                <p>Contactez notre équipe pour en savoir plus.</p>
            </div>
            <a href="contact.php" class="btn-hero-primary">
                <i class="fas fa-envelope me-2"></i>Nous contacter
            </a>
        </div>
    </div>
</section>


<!-- Script des tabs -->
<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).classList.add('active');
    });
});
</script>

<?php include __DIR__ . '/components/footer.php'; ?>
