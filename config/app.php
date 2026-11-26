<?php

declare(strict_types=1);

return [
    'name' => 'Student Learning Hub',
    'name_ar' => 'مركز التعلّم الطلابي',
    'tagline_ar' => 'مساحة أكاديمية للقراءة والتعلّم',
    'tagline_en' => 'An academic space for reading and learning',
    'env' => 'local',
    'debug' => false,
    'timezone' => 'UTC',
    'display_timezone' => 'Africa/Cairo',
    'default_locale' => 'ar',
    'locales' => ['ar', 'en'],
    'session' => [
        'name' => 'slh_session',
        'idle_timeout' => 1800,
        'absolute_timeout' => 28800,
        'cookie_path' => '/',
        // Kept outside the public web root so Apache does not depend on XAMPP's
        // shared temporary directory permissions.
        'save_path' => 'storage/sessions',
    ],
    'admin' => [
        'posts_per_page' => 10,
        'public_posts_per_page' => 6,
    ],
];
