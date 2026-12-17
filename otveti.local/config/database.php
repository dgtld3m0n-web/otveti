<?php
declare(strict_types=1);

return [
    'host'     => $_ENV['DB_HOST']     ?? 'MySQL-8.4',
    'port'     => (int) ($_ENV['DB_PORT'] ?? 3306),
    'database' => $_ENV['DB_NAME']     ?? 'otveti',
    'username' => $_ENV['DB_USER']     ?? 'root',
    'password' => $_ENV['DB_PASS']     ?? '',
    'charset'  => 'utf8mb4',
];