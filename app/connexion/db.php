<?php

$database = __DIR__ . '/../sql/gargote.sqlite';

try {
    $pdo = new PDO('sqlite:' . $database);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec('PRAGMA foreign_keys = ON');



} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}