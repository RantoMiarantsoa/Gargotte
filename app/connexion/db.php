<?php

$database = __DIR__ . '/../database/gargote.sqlite';

try {
    $pdo = new PDO('sqlite:' . $database);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Activer les clés étrangères
    $pdo->exec('PRAGMA foreign_keys = ON');

    // Retourner l'objet PDO
    return $pdo;

} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}
