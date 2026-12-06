<?php
// Salin file ini menjadi config.php dan sesuaikan dengan konfigurasi database lokal Anda
return [
    'db_host' => getenv('DB_HOST') ?: 'localhost',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'db_name' => getenv('DB_NAME') ?: 'dangerous_routes',
];
