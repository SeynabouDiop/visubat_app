<?php
require_once __DIR__ . '/../components/fonctions.php';
exigerClient();

// Récupération des infos du client
$stmt = $pdo->prepare('SELECT u.*, s.nom AS site_nom FROM utilisateurs_finaux u JOIN sites s ON s.id = u.site_id WHERE u.id = ?');
$stmt->execute([$_SESSION['client_id']]);
$client = $stmt->fetch();

$erreur = null;
$succes = null;

// Traitement des formulaires
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCsrf($_POST['csrf'] ?? null)) {
    $action = $_POST['action'] ?? '';

    // --- MISE A JOUR DU PROFIL ---
    if ($action === 'profil') {
        $prenom = trim($_POST['prenom'] ?? '');
        $nom    = trim($_POST['nom'] ?? '');
        $email  = trim($_POST['email'] ?? '');

        if ($prenom === '' || $nom === '' || $email === '') {
            $erreur = 'Tous les champs sont requis.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Adresse email invalide.';
        } else {
            // Vérifier que l'email n'est pas déjà pris
            $check = $pdo->prepare('SELECT id FROM utilisateurs_finaux WHERE email = ? AND id != ?');
            $check->execute([$email, $_SESSION['client_id']]);
            if ($check->fetch()) {
                $erreur = 'Cet email est déjà utilisé par un autre compte.';
            } else {
                $pdo->prepare('UPDATE utilisateurs_finaux SET prenom=?, nom=?, email=? WHERE id=?')
                    ->execute([$prenom, $nom, $email, $_SESSION['client_id']]);
                
                $_SESSION['client_prenom'] = $prenom; // Mettre à jour la session
                $succes = 'Profil mis à jour avec succès.';
                
                // Mettre à jour les données locales pour l'affichage
                $client['prenom'] = $prenom;
                $client['nom'] = $nom;
                $client['email'] = $email;
            }
        }
    } 
    // --- CHANGEMENT DE MOT DE PASSE ---
    elseif ($action === 'mdp') {
        $actuel = $_POST['mdp_actuel'] ?? '';
        $nouveau = $_POST['mdp_nouveau'] ?? '';
        $confirme = $_POST['mdp_confirme'] ?? '';

        if (!password_verify($actuel, $client['mot_de_passe'])) {
            $erreur = 'Le mot de passe actuel est incorrect.';
        } elseif (strlen($nouveau) < 6) {
            $erreur = 'Le nouveau mot de passe doit faire au moins 6 caractères.';
        } elseif ($nouveau !== $confirme) {
            $erreur = 'Les deux mots de passe ne correspondent pas.';
        } else {
            $hash = password_hash($nouveau, PASSWORD_BCRYPT);
            $pdo->prepare('UPDATE utilisateurs_finaux SET mot_de_passe=? WHERE id=?')
                ->execute([$hash, $_SESSION['client_id']]);
            $succes = 'Mot de passe modifié avec succès.';
        }
    }
}

$csrf = genererTokenCsrf();
$pageTitle = 'Mon profil';
$bodyClass = 'page-dashboard';
include __DIR__ . '/../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <main class="dashboard-main">
        <?php include __DIR__ . '/_topbar.php'; ?>

        <div class="dashboard-content">
            <div class="dash-page-title">
                <h1>Mon profil</h1>
                <p>Gérez vos informations personnelles et votre sécurité.</p>
            </div>

            <?php if ($succes): ?>
                <div class="alert alert-success" style="border-radius:14px;"><i class="fas fa-check-circle me-2"></i><?= e($succes) ?></div>
            <?php endif; ?>
            <?php if ($erreur): ?>
                <div class="alert alert-danger" style="border-radius:14px;"><i class="fas fa-circle-exclamation me-2"></i><?= e($erreur) ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- CARTE IDENTITÉ -->
                <div class="col-lg-4">
                    <div class="dash-panel text-center">
                        <div class="profile-avatar-large"><i class="fas fa-user"></i></div>
                        <h3 class="mt-3" style="font-weight:800; color:var(--bleu-marine);"><?= e($client['prenom'].' '.$client['nom']) ?></h3>
                        <p style="color: #5A6E8A;">Client · <?= e($client['site_nom']) ?></p>
                        <span class="status-badge active">Compte actif</span>
                        <hr style="border-color:rgba(10,42,94,.08); margin: 1.5rem 0;">
                        <p class="small text-muted text-start">
                            <i class="fas fa-calendar me-2 text-orange"></i> Membre depuis le <?= date('d/m/Y', strtotime($client['date_creation'])) ?>
                        </p>
                    </div>
                </div>

                <div class="col-lg-8">
                    <!-- FORMULAIRE INFOS -->
                    <div class="dash-panel mb-4">
                        <div class="panel-header"><h3><i class="fas fa-user-gear me-2"></i>Informations personnelles</h3></div>
                        <form method="POST" class="settings-form">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="action" value="profil">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>Prénom *</label>
                                    <input type="text" name="prenom" class="dash-input" value="<?= e($client['prenom']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label>Nom *</label>
                                    <input type="text" name="nom" class="dash-input" value="<?= e($client['nom']) ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label>Email *</label>
                                    <input type="email" name="email" class="dash-input" value="<?= e($client['email']) ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label>Site lié (lecture seule)</label>
                                    <input type="text" class="dash-input" value="<?= e($client['site_nom']) ?>" disabled style="background:#f8f9fa; color:#6c757d;">
                                </div>
                            </div>
                            <button type="submit" class="btn-dash-primary mt-4"><i class="fas fa-save me-2"></i>Enregistrer les modifications</button>
                        </form>
                    </div>

                    <!-- FORMULAIRE MOT DE PASSE -->
                    <div class="dash-panel">
                        <div class="panel-header"><h3><i class="fas fa-lock me-2"></i>Changer le mot de passe</h3></div>
                        <form method="POST" class="settings-form">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="action" value="mdp">
                            
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label>Mot de passe actuel *</label>
                                    <input type="password" name="mdp_actuel" class="dash-input" required>
                                </div>
                                <div class="col-md-6">
                                    <label>Nouveau mot de passe *</label>
                                    <input type="password" name="mdp_nouveau" class="dash-input" required minlength="6">
                                </div>
                                <div class="col-md-6">
                                    <label>Confirmer le nouveau mot de passe *</label>
                                    <input type="password" name="mdp_confirme" class="dash-input" required minlength="6">
                                </div>
                            </div>
                            <button type="submit" class="btn-dash-secondary mt-4"><i class="fas fa-key me-2"></i>Modifier le mot de passe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>