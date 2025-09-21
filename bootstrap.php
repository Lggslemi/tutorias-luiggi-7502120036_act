<?php
require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config/config.php';

// ----
$pdo = new PDO($config['db']['dsn'], $config['db']['user'], $config['db']['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$container = [
    'config' => $config,
    'pdo' => $pdo
];

return $container;
