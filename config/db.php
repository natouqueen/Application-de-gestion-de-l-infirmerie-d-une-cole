<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'infirmiere');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}

// Démarrage de la session
session_start();

// Constantes du projet
define('BASE_URL', 'http://localhost/infirmerie/');
define('LOGO_PATH', 'logo.jpeg');
define('LOGO_FULL_PATH', __DIR__ . '/../logo.jpeg');
