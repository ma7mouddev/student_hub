<?php

declare(strict_types=1);

return [
    // A private random value used to hash login IP addresses before storage.
    'ip_pepper' => '87e36bf759e9d5160d4dab7ddfe2af022142159e77022bd55dea2d341ce34399',
    'login_max_attempts' => 5,
    'login_window_minutes' => 15,
    'login_lockout_minutes' => 15,
    'password_min_length' => 12,
    'password_max_length' => 200,
    'csp' => "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; img-src 'self' data: https:; font-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'",
];
