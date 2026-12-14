<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

// Récupération des sites et niveaux
$sites = $pdo->query('SELECT id, nom FROM sites ORDER BY nom')->fetchAll();
$niveaux = $pdo->query('SELECT id, nom, site_id FROM niveaux ORDER BY ordre, nom')->fetchAll();

$erreur = null;
$motDePasseGenere = null;
$clientCree = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCsrf($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée.';
    } else {
        $prenom = trim($_POST['prenom'] ?? '');
        $nom    = trim($_POST['nom'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $siteId = (int)($_POST['site_id'] ?? 0);
        $nivId  = ($_POST['niveau_id'] ?? '') !== '' ? (int)$_POST['niveau_id'] : null;
        $actif  = isset($_POST['actif']) ? 1 : 0;

        if ($prenom === '' || $nom === '' || $email === '' || !$siteId) {
            $erreur = 'Prénom, nom, email et site sont obligatoires.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Adresse email invalide.';
        } else {
            $exists = $pdo->prepare('SELECT id FROM utilisateurs_finaux WHERE email = ?');
            $exists->execute([$email]);
            if ($exists->fetch()) {
                $erreur = 'Cet email est déjà utilisé.';
            } else {
                // Mot de passe généré automatiquement
                $mdpClair = genererMotDePasse(10);
                $hash = password_hash($mdpClair, PASSWORD_BCRYPT);

                $pdo->prepare(
                    'INSERT INTO utilisateurs_finaux
                     (prenom, nom, email, mot_de_passe, site_id, niveau_id, actif)
                     VALUES (?,?,?,?,?,?,?)'
                )->execute([$prenom, $nom, $email, $hash, $siteId, $nivId, $actif]);

                $_SESSION['flash'] = "Client « $prenom $nom » créé.";
                $motDePasseGenere = $mdpClair;
                $clientCree = [
                    'prenom' => $prenom,
                    'nom' => $nom,
                    'email' => $email
                ];
            }
        }
    }
}
$csrf = genererTokenCsrf();
$pageTitle = 'Nouveau client';
include __DIR__ . '/../../components/header.php';
?>
<div class="page-dashboard">
    <?php include __DIR__ . '/../_sidebar.php'; ?>
    
    <main class="dashboard-main">
        <div class="dashboard-content">

        <?php include __DIR__ . '/../_topbar.php'; ?>

            <?php if ($motDePasseGenere): ?>
                <!-- AFFICHAGE DU MOT DE PASSE GÉNÉRÉ -->
                <div class="dash-page-title">
                    <h1>✅ Client créé avec succès</h1>
                </div>

                <div class="dash-panel" style="max-width:700px;border-left:4px solid var(--orange-vif);">
                    <div class="alert alert-warning" style="border-radius:14px;">
                        <i class="fas fa-triangle-exclamation me-2"></i>
                        <strong>Important :</strong> note ces identifiants maintenant. Le mot de passe
                        ne sera <strong>plus jamais affiché</strong> en clair.
                    </div>

                    <div class="settings-form" style="background:rgba(245,124,0,.05);padding:1.5rem;border-radius:16px;">
                        <div style="margin-bottom:1rem;">
                            <label style="font-size:.8rem;color:#5A6E8A;">Nom complet</label>
                            <div style="font-weight:800;font-size:1.1rem;color:var(--bleu-marine);">
                                <?= e($clientCree['prenom'].' '.$clientCree['nom']) ?>
                            </div>
                        </div>
                        <div style="margin-bottom:1rem;">
                            <label style="font-size:.8rem;color:#5A6E8A;">Email (identifiant)</label>
                            <div style="font-weight:800;font-size:1.1rem;color:var(--bleu-marine);font-family:monospace;">
                                <?= e($clientCree['email']) ?>
                            </div>
                        </div>
                        <div>
                            <label style="font-size:.8rem;color:#5A6E8A;">Mot de passe temporaire</label>
                            <div style="display:flex;align-items:center;gap:.5rem;">
                                <span id="mdpGenere"
                                      style="font-weight:900;font-size:1.4rem;color:var(--orange-vif);
                                             font-family:monospace;letter-spacing:2px;
                                             background:white;padding:.6rem 1rem;border-radius:10px;flex:1;
                                             border:2px dashed var(--orange-vif);">
                                    <?= e($motDePasseGenere) ?>
                                </span>
                                <button type="button" class="btn-dash-secondary" onclick="copierMdp(this)" title="Copier">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3" style="border-radius:14px;font-size:.85rem;">
                        <i class="fas fa-info-circle me-2"></i>
                        Le client pourra modifier son mot de passe depuis son espace personnel
                        (<strong>Profil</strong>) après sa première connexion.
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <a href="/visubat/admin/clients/index.php" class="btn-dash-primary">
                            <i class="fas fa-list me-2"></i>Retour à la liste
                        </a>
                        <a href="creer.php" class="btn-dash-secondary">
                            <i class="fas fa-plus me-2"></i>Créer un autre client
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <!-- FORMULAIRE DE CRÉATION -->
                <div class="dash-page-title">
                    <h1>Nouveau client final</h1>
                    <p>Le mot de passe sera généré automatiquement.</p>
                </div>
                <div class="dash-panel" style="max-width:700px;">
                    <?php if ($erreur): ?>
                        <div class="alert alert-danger"><?= e($erreur) ?></div>
                    <?php endif; ?>
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>Prénom *</label>
                                <input type="text" name="prenom" class="dash-input" required
                                       value="<?= e($_POST['prenom'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label>Nom *</label>
                                <input type="text" name="nom" class="dash-input" required
                                       value="<?= e($_POST['nom'] ?? '') ?>">
                            </div>
                        </div>

                        <label>Email *</label>
                        <input type="email" name="email" class="dash-input" required
                               value="<?= e($_POST['email'] ?? '') ?>">

                        <label>Site *</label>
                        <select name="site_id" class="dash-select" required id="siteSelect">
                            <option value="">— Sélectionner un site —</option>
                            <?php foreach ($sites as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= ($_POST['site_id']??'')==$s['id']?'selected':'' ?>>
                                    <?= e($s['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label>Niveau (optionnel)</label>
                        <select name="niveau_id" class="dash-select" id="niveauSelect">
                            <option value="">— Tous les niveaux du site —</option>
                            <?php foreach ($niveaux as $n): ?>
                                <!-- On met un attribut data-site pour que le JS puisse filtrer -->
                                <option value="<?= $n['id'] ?>" data-site="<?= $n['site_id'] ?>" style="display:none;">
                                    <?= e($n['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="actif" id="actif" checked>
                            <label class="form-check-label" for="actif">Compte actif</label>
                        </div>

                        <div class="alert alert-info mt-3" style="border-radius:14px;font-size:.85rem;">
                            <i class="fas fa-key me-2"></i>
                            Le mot de passe sera <strong>généré automatiquement</strong> et affiché une seule fois
                            après la création. Notez-le pour le transmettre au client.
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button class="btn-dash-primary">
                                <i class="fas fa-user-plus me-2"></i>Créer le client
                            </button>
                            <a href="index.php" class="btn-dash-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </main>
</div>

<!-- SCRIPT POUR FILTRER LES NIVEAUX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const siteSelect = document.getElementById('siteSelect');
    const niveauSelect = document.getElementById('niveauSelect');

    if (siteSelect && niveauSelect) {
        // Fonction pour filtrer les niveaux selon le site
        function filtrerNiveaux() {
            const siteId = siteSelect.value;
            
            // On récupère la valeur sélectionnée avant de cacher
            let niveauActuel = niveauSelect.value;

            Array.from(niveauSelect.options).forEach(o => {
                if (!o.value) return; // On ignore l'option "Tous les niveaux"
                
                if (o.dataset.site === siteId) {
                    o.style.display = ''; // Afficher
                } else {
                    o.style.display = 'none'; // Cacher
                }
            });

            // Si on a changé de site, on remet le niveau à zéro
            if (siteId !== siteSelect.dataset.lastSite) {
                niveauSelect.value = '';
                siteSelect.dataset.lastSite = siteId;
            }
        }

        // Au changement de site
        siteSelect.addEventListener('change', filtrerNiveaux);

        // Au chargement de la page (si on a soumis le formulaire avec une erreur)
        if (siteSelect.value !== "") {
            filtrerNiveaux();
            
            // Restaurer la valeur du niveau si elle avait été choisie avant l'erreur
            const selectedNiveau = "<?= e($_POST['niveau_id'] ?? '') ?>";
            if (selectedNiveau) {
                niveauSelect.value = selectedNiveau;
            }
        }
    }
});

// Fonction pour copier le mot de passe
function copierMdp(btn) {
    const txt = document.getElementById('mdpGenere').textContent.trim();
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(txt).then(() => {
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => btn.innerHTML = original, 1500);
        });
    } else {
        const ta = document.createElement('textarea');
        ta.value = txt;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => btn.innerHTML = original, 1500);
    }
}
</script>
