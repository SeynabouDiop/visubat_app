<?php
require_once __DIR__ . '/components/fonctions.php';
$pageTitle = 'VISUBAT · Contact';
$bodyClass = 'page-contact';
include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';

$messageEnvoye = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ici tu peux enregistrer le message dans une table contact si tu veux
    $messageEnvoye = true;
}
?>

<section class="contact-split">
    <!-- GAUCHE -->
    <div class="contact-left">
        <div class="contact-left-inner">
            <span class="section-kicker light">Contact</span>
            <h2 class="contact-title">Parlons de <br>votre projet</h2>
            <p class="contact-desc">
                Une question sur VISUBAT ? Un projet de chantier à équiper ?
                Notre équipe vous répond sous 24h.
            </p>

            <div class="contact-info">
                <div class="ci-item">
                    <i class="fas fa-envelope"></i>
                    <div><span>Email</span><strong>contact@digiplanit.sn</strong></div>
                </div>
                <div class="ci-item">
                    <i class="fas fa-phone"></i>
                    <div><span>Téléphone</span><strong>+221 33 000 00 00</strong></div>
                </div>
                <div class="ci-item">
                    <i class="fas fa-location-dot"></i>
                    <div><span>Adresse</span><strong>Dakar, Sénégal</strong></div>
                </div>
            </div>
        </div>
    </div>

    <!-- DROITE -->
    <div class="contact-right">
        <div class="contact-form-card">
            <h2>Envoyez-nous un message</h2>
            <p class="form-sub">Nous vous répondrons rapidement.</p>

            <?php if ($messageEnvoye): ?>
                <div class="alert alert-success" style="border-radius:14px;">
                    <i class="fas fa-check-circle me-2"></i>Message envoyé avec succès !
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Nom complet</label>
                <input type="text" name="nom" required class="mb-3">

                <label>Email</label>
                <input type="email" name="email" required class="mb-3">

                <label>Message</label>
                <textarea name="message" rows="5" required class="mb-3"></textarea>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                </button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/components/footer.php'; ?>
