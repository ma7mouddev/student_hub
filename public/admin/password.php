<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Security\Csrf;
use App\Core\Security\Password;
use App\Core\Security\Session;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\AdminRepository;
use App\Features\AcademyCore\Auth\Auth;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin();
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $current = isset($_POST['current_password']) && is_string($_POST['current_password']) ? $_POST['current_password'] : '';
    $new = isset($_POST['new_password']) && is_string($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirmation = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $hash = (string) ($admin['password_hash'] ?? '');

    if ($current === '') {
        $errors['current_password'] = t('validation.required');
    } elseif (!Password::verify($current, $hash)) {
        $errors['current_password'] = t('auth.wrong_current');
    }

    if ($new === '') {
        $errors['new_password'] = t('validation.required');
    } else {
        $strengthErrors = Password::strengthErrors($new);
        if ($strengthErrors !== []) {
            $errors['new_password'] = t($strengthErrors[0]);
        } elseif (Password::verify($new, $hash)) {
            $errors['new_password'] = t('auth.password_same');
        }
    }

    if ($confirmation === '') {
        $errors['confirm_password'] = t('validation.required');
    } elseif ($new !== $confirmation) {
        $errors['confirm_password'] = t('auth.password_mismatch');
    }

    if ($errors === []) {
        $repository = new AdminRepository(Connection::get());
        $repository->updatePassword((int) $admin['id'], Password::hash($new));
        Session::regenerate();
        Csrf::rotate();
        AuditLogger::log((int) $admin['id'], 'password.changed');
        Flash::add('success', t('auth.changed'));
        redirect('admin/password.php', 303);
    }
}

View::render('Features.AcademyCore\Auth.Views.password', [
    'pageTitle' => t('auth.password_title'),
    'metaDescription' => t('auth.password_lead'),
    'admin' => $admin,
    'errors' => $errors,
], 'admin');
