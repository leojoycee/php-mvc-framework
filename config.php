<?php
return [
    'db' => [
        'dsn' => getenv('DB_DSN') ?: 'sqlite::memory:',
        'user' => getenv('DB_USER') ?: '',
        'pass' => getenv('DB_PASS') ?: '',
    ],
    'app' => [
        'env' => getenv('APP_ENV') ?: 'dev',
        'debug' => getenv('APP_DEBUG') === '1',
    ],
];
