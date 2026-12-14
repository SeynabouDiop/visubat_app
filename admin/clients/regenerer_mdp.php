<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierTokenCsrf($_POST['csrf'] ?? null)) {
    http_response_code(403); exit('Requête invalide.');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['flash'] = 'Client introuvable.';
    header('Location: index.php'); exit;
}

// Vérifie que le client existe
$stmt = $pdo->prepare('SELECT prenom, nom, email FROM utilisateurs_finaux WHERE id = ?');
$stmt->execute([$id]);
$client = $stmt->fetch();
if (!$client) {
    $_SESSION['flash'] = 'Client introuvable.';
    header('Location: index.php'); exit;
}

// Génération + hachage
$mdpClair = genererMotDePasse(10);
$hash = password_hash($mdpClair, PASSWORD_BCRYPT);

$pdo->prepare('UPDATE utilisateurs_finaux SET mot_de_passe = ? WHERE id = ?')
    ->execute([$hash, $id]);

// Stocke le mot de passe en session pour affichage unique
$_SESSION['mdp_regenere'] = [
    'client' => $client['prenom'].' '.$client['nom'],
    'email'  => $client['email'],
    'mdp'    => $mdpClair
];

header('Location: index.php'); exit;