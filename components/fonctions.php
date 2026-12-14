<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// URL DE BASE (à modifier si tu changes de dossier ou de serveur)
define('BASE_URL', '/visubat/');

require_once __DIR__ . '/../config/connexion.php';

/* ---------- SÉCURITÉ ---------- */
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function genererTokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifierTokenCsrf(?string $token): bool
{
    return !empty($_SESSION['csrf']) && $token !== null && hash_equals($_SESSION['csrf'], $token);
}

function getIpReelle(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/* ---------- AUTH ---------- */
function estConnecteAdmin(): bool
{
    return !empty($_SESSION['admin_id']);
}
function estConnecteClient(): bool
{
    return !empty($_SESSION['client_id']);
}
function exigerAdmin(): void
{
    if (!estConnecteAdmin()) {
        header('Location: /admin/connexion.php');
        exit;
    }
}
function exigerClient(): void
{
    if (!estConnecteClient()) {
        header('Location: /client/connexion.php');
        exit;
    }
}

/* ---------- JOURNALISATION ACCÈS VIDÉO ---------- */
function enregistrerAcces(PDO $pdo, int $userId, int $cameraId, string $mode, ?string $dateHeure = null): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO acces_videos (utilisateur_id, camera_id, mode, date_heure_vue, adresse_ip)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $cameraId, $mode, $dateHeure, getIpReelle()]);
}

/* ---------- COMPTEURS DASHBOARD ---------- */
function compter(PDO $pdo, string $table, string $where = '1'): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM $table WHERE $where")->fetchColumn();
}

/* ---------- GÉNÉRATION MOT DE PASSE ---------- */
/**
 * Génère un mot de passe sécurisé lisible (10 caractères alphanumériques + 1 symbole).
 * Utilise random_int pour être cryptographiquement sûr.
 */
function genererMotDePasse(int $longueur = 10): string {
    $majuscules = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // sans I et O (confusion 1/0)
    $minuscules = 'abcdefghijkmnopqrstuvwxyz'; // sans l
    $chiffres   = '23456789';
    $symboles   = '!@#$%&*';
    $tous = $majuscules . $minuscules . $chiffres . $symboles;

    // Garantir au moins 1 de chaque catégorie
    $mdp  = $majuscules[random_int(0, strlen($majuscules) - 1)];
    $mdp .= $minuscules[random_int(0, strlen($minuscules) - 1)];
    $mdp .= $chiffres[random_int(0, strlen($chiffres) - 1)];
    $mdp .= $symboles[random_int(0, strlen($symboles) - 1)];

    // Compléter avec des caractères aléatoires
    for ($i = strlen($mdp); $i < $longueur; $i++) {
        $mdp .= $tous[random_int(0, strlen($tous) - 1)];
    }

    // Mélanger pour ne pas avoir un ordre prévisible
    return str_shuffle($mdp);
}