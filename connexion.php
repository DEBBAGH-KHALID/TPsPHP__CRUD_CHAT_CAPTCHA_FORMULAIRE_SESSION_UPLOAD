<?php
// Connexion à MySQL (réglages par défaut de XAMPP)
$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');

// Création de la base et de la table si elles n'existent pas
$pdo->exec('CREATE DATABASE IF NOT EXISTS tp_session');
$pdo->exec('USE tp_session');
$pdo->exec(file_get_contents(__DIR__ . '/database.sql'));
