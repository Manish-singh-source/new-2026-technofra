<?php

$config = [
    'username' => getenv('FRAGO_ADMIN_USERNAME') ?: '',
    'password' => getenv('FRAGO_ADMIN_PASSWORD') ?: '',
    'password_hash' => getenv('FRAGO_ADMIN_PASSWORD_HASH') ?: '',
];

$localConfigPath = __DIR__ . '/frago-admin-config.local.php';
if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;
    if (is_array($localConfig)) {
        $config = array_replace($config, $localConfig);
    }
}

return $config;
