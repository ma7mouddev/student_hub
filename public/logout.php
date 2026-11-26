<?php

declare(strict_types=1);

use App\Core\Support\Flash;
use App\Features\AcademyCore\Auth\Auth;

require dirname(__DIR__) . '/app/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    abort(405);
}

verify_csrf();
Auth::logout();
Flash::add('success', t('auth.logged_out'));
redirect('', 303);
