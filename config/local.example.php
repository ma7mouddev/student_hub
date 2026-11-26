<?php

declare(strict_types=1);

/*
 * Copy this file to config/local.php and replace every placeholder.
 * config/local.php is ignored by Git. Prefer tools/setup_database.ps1,
 * which generates random secrets and writes this file automatically.
 */
return [
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3305,
        'database' => 'student_learning_hub',
        'user' => 'slh_app',
        'password' => 'REPLACE_WITH_A_STRONG_RANDOM_PASSWORD',
    ],
    'security' => [
        // 64 hexadecimal characters generated with random_bytes(32).
        'ip_pepper' => 'REPLACE_WITH_64_RANDOM_HEX_CHARACTERS',
    ],
];
