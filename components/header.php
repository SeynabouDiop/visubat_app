<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>VISUBAT · <?= $pageTitle ?? 'Suivi de chantier' ?></title>
    
    <!-- L'ICÔNE DU SITE (FAVICON) -->
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>img/logo.png">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Ton CSS avec la constante -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body class="<?= $bodyClass ?? '' ?>">