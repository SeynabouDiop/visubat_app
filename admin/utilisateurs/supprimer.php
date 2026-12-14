<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierTokenCsrf($_POST['csrf'] ?? null)) {
    http_response_code(403); exit('Requête invalide.');
}

$id = (int)($_POST['id'] ?? 0);

// Un admin ne peut pas supprimer son propre compte
if ($id > 0 && $id !== (int)$_SESSION['admin_id']) {
    $pdo->prepare('DELETE FROM administrateurs WHERE id = ?')->execute([$id]);
    $_SESSION['flash'] = 'Administrateur supprimé.';
} else {
    $_SESSION['flash'] = 'Impossible de supprimer votre propre compte.';
}

header('Location: index.php'); exit;