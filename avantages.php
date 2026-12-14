<?php
require_once __DIR__ . '/components/fonctions.php';
$pageTitle = 'VISUBAT · Avantages';
$bodyClass = 'page-advantages';
include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

<!-- ===================== HEADER ===================== -->
<section class="page-header">
    <div class="container">
        <span class="section-kicker">Avantages</span>
        <h1 class="page-title">Pourquoi choisir <span class="gradient-text">VISUBAT</span> ?</h1>
        <p class="page-lead">
            La transparence et la tranquillité d'esprit pour tous les acteurs
            de l'immobilier : investisseurs de la diaspora, propriétaires et promoteurs.
        </p>
    </div>
</section>

<!-- ===================== KPI ===================== -->
<section class="section-advantages-bento">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <h2 class="section-title mb-3">Des chiffres qui parlent</h2>
                <p class="page-lead mb-4">
                    VISUBAT a été conçu pour répondre à un problème réel :
                    le manque de visibilité des investisseurs sur leur chantier.
                </p>
                <div class="kpi-row">
                    <div class="kpi"><strong>24/7</strong><span>Surveillance continue</span></div>
                    <div class="kpi"><strong>100%</strong><span>Accès sécurisé</span></div>
                    <div class="kpi"><strong>0</strong><span>Mauvaise surprise</span></div>
                    <div class="kpi"><strong>∞</strong><span>Consultations illimitées</span></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="adv-grid">
                    <div class="adv-card adv-wide adv-orange">
                        <i class="fas fa-globe"></i>
                        <h3>Accessible depuis le monde entier</h3>
                        <p>Que vous soyez en Europe, en Amérique ou en Afrique, suivez votre chantier en temps réel, sans avoir à vous déplacer.</p>
                    </div>
                    <div class="adv-card">
                        <i class="fas fa-clock"></i>
                        <h3>Disponible 24/7</h3>
                        <p>Consultation illimitée, jour et nuit, depuis n'importe où.</p>
                    </div>
                    <div class="adv-card">
                        <i class="fas fa-lock"></i>
                        <h3>Sécurisé</h3>
                        <p>Accès protégés, journalisation complète des consultations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== GRILLE AVANTAGES COMPLÈTE ===================== -->
<section class="section-home-bento">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Bénéfices</span>
            <h2 class="section-title">Ce que <span class="gradient-text">VISUBAT</span> change pour vous</h2>
        </div>
        <div class="adv-grid">
            <div class="adv-card adv-tall">
                <i class="fas fa-eye"></i>
                <h3>Transparence totale</h3>
                <p>Fini les découvertes amères lors d'un retour au pays : vous voyez l'avancement réel de votre chantier à chaque instant.</p>
            </div>
            <div class="adv-card adv-orange-soft">
                <i class="fas fa-hand-holding-dollar"></i>
                <h3>Investissement sécurisé</h3>
                <p>Vos fonds sont utilisés de manière efficiente et vous pouvez le vérifier par vous-même.</p>
            </div>
            <div class="adv-card">
                <i class="fas fa-users"></i>
                <h3>Multi-utilisateurs</h3>
                <p>Un compte dédié pour chaque propriétaire, avec des droits précis par site et par niveau.</p>
            </div>
            <div class="adv-card adv-wide">
                <i class="fas fa-chart-line"></i>
                <h3>Meilleure maîtrise des projets</h3>
                <p>Les promoteurs peuvent suivre plusieurs chantiers simultanément et offrir à leurs clients une visibilité inédite.</p>
            </div>
            <div class="adv-card">
                <i class="fas fa-bell"></i>
                <h3>Alertes en temps réel</h3>
                <p>Notifications en cas d'événement important sur votre chantier.</p>
            </div>
            <div class="adv-card">
                <i class="fas fa-video"></i>
                <h3>LIVE & REPLAY</h3>
                <p>Suivez en direct ou consultez l'historique selon vos besoins.</p>
            </div>
            <div class="adv-card adv-orange">
                <i class="fas fa-graduation-cap"></i>
                <h3>Solution clé en main</h3>
                <p>Installation, configuration, administration et support : DIGIPLANIT s'occupe de tout.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== TABLEAU COMPARATIF ===================== -->
<section class="section-tabs">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Comparaison</span>
            <h2 class="section-title">VISUBAT vs. suivi traditionnel</h2>
        </div>
        <table class="compare-table">
            <thead>
                <tr>
                    <th>Critère</th>
                    <th>Suivi traditionnel</th>
                    <th>VISUBAT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Visibilité en temps réel</td>
                    <td><i class="fas fa-times-circle no"></i></td>
                    <td><i class="fas fa-check-circle yes"></i> LIVE</td>
                </tr>
                <tr>
                    <td>Historique vidéo</td>
                    <td><i class="fas fa-times-circle no"></i></td>
                    <td><i class="fas fa-check-circle yes"></i> REPLAY</td>
                </tr>
                <tr>
                    <td>Consultation à distance</td>
                    <td><i class="fas fa-times-circle no"></i></td>
                    <td><i class="fas fa-check-circle yes"></i> Partout dans le monde</td>
                </tr>
                <tr>
                    <td>Journalisation des accès</td>
                    <td><i class="fas fa-times-circle no"></i></td>
                    <td><i class="fas fa-check-circle yes"></i> Complète</td>
                </tr>
                <tr>
                    <td>Alertes automatiques</td>
                    <td><i class="fas fa-times-circle no"></i></td>
                    <td><i class="fas fa-check-circle yes"></i> Temps réel</td>
                </tr>
                <tr>
                    <td>Multi-utilisateurs</td>
                    <td><i class="fas fa-times-circle no"></i></td>
                    <td><i class="fas fa-check-circle yes"></i> Illimité</td>
                </tr>
                <tr>
                    <td>Support technique</td>
                    <td>Variable</td>
                    <td><i class="fas fa-check-circle yes"></i> DIGIPLANIT</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="section-cta-home">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Convaincu ?</h2>
                <p>Découvrez nos fonctionnalités en détail.</p>
            </div>
            <a href="fonctionnalites.php" class="btn-hero-primary">
                <i class="fas fa-arrow-right me-2"></i>Voir les fonctionnalités
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/components/footer.php'; ?>
