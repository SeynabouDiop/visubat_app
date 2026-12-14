<?php
require_once __DIR__ . '/../components/fonctions.php';
session_destroy();
header('Location: connexion.php');
exit;