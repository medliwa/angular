<?php
/**
 * Configuration base de données XAMPP
 * Par défaut : utilisateur "root", pas de mot de passe
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'atelier');
define('DB_USER', 'root');
define('DB_PASS', '');

function getConnection(): PDO {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    return new PDO($dsn, DB_USER, DB_PASS, $options);
}
