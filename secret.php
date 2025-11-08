<?php
require_once 'loader.php';

EnvLoader::load(__DIR__ . '/safe.env');

return [
    'serverSeed' => $_ENV['SERVER_SEED'] ?? '',
    'discord_webhook' => $_ENV['DISCORD_WEBHOOK'] ?? '',
    'host' => $_ENV['HOST'] ?? '',
    'user' => $_ENV['USER'] ?? '',
    'pass' => $_ENV['PASSWORD'] ?? '',
];
?>