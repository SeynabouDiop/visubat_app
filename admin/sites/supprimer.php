<?php
require_once __DIR__ . '/../../components/fonctions.php';
exigerAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierTokenCsrf($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('Requête invalide.');
}
$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM sites WHERE id = ?');
    $stmt->execute([$id]);
    $_SESSION['flash'] = 'Site supprimé.';
}
header('Location: index.php');
exit;