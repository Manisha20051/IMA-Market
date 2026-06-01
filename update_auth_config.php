<?php
$config = file_get_contents('config/auth.php');
if (!str_contains($config, "'super_admin' => [")) {
    $config = str_replace(
        "'seller' => [",
        "'super_admin' => [\n            'driver' => 'session',\n            'provider' => 'users',\n        ],\n\n        'seller' => [",
        $config
    );
    file_put_contents('config/auth.php', $config);
}
echo "Updated config/auth.php\n";
