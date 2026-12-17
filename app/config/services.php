<?php

use flight\Engine;
use flight\database\PdoWrapper;
use flight\debug\database\PdoQueryCapture;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;

/*********************************************
 *         FlightPHP Service Setup
 *********************************************/

/*********************************************
 *           Tracy Debugger Setup
 *********************************************/

Debugger::enable();

// Détecter les routes API
$uri = $_SERVER['REQUEST_URI'] ?? '';

$isApi = str_starts_with($uri, '/api/');

// Désactiver uniquement la barre Tracy pour les API
if ($isApi) {
    Debugger::$showBar = false;
}

// Configuration des logs Tracy
Debugger::$logDirectory = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'log';

Debugger::$strictMode = true;

// Charger les extensions Tracy uniquement si la barre est activée
if (Debugger::$showBar === true && php_sapi_name() !== 'cli') {
    (new TracyExtensionLoader($app));
}

/**********************************************
 *         Database Service Setup
 **********************************************/

// MySQL Example:
// $dsn = 'mysql:host=' . $config['database']['host'] . ';dbname=' . $config['database']['dbname'] . ';charset=utf8mb4';

// SQLite Example:
// $dsn = 'sqlite:' . $config['database']['file_path'];

// Enregistrement du service PDO Flight
// $pdoClass = Debugger::$showBar === true
//     ? PdoQueryCapture::class
//     : PdoWrapper::class;

// $app->register('db', $pdoClass, [
//     $dsn,
//     $config['database']['user'] ?? null,
//     $config['database']['password'] ?? null
// ]);

/**********************************************
 *         Third-Party Integrations
 **********************************************/

// Google OAuth Example:
// $app->register('google_oauth', Google_Client::class, [$config['google_oauth']]);

// Redis Example:
// $app->register('redis', Redis::class, [
//     $config['redis']['host'],
//     $config['redis']['port']
// ]);
