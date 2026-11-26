<?php

declare(strict_types=1);

/*
 * Non-secret database defaults. Real credentials live in config/local.php,
 * which is ignored by Git and never placed inside the public web root.
 */
return [
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => 3305,
    'database' => 'student_learning_hub',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_0900_ai_ci',
    'user' => 'slh_app',
    // Real credentials live only in config/local.php (ignored by Git).
    'password' => 'mh20081010',
];
