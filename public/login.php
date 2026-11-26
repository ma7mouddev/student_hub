<?php

declare(strict_types=1);

use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;

require dirname(__DIR__) . '/app/bootstrap.php';

if (Auth::check()) {
    redirect('admin/index.php');
}

$errors = [];
$email = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $email = mb_strtolower(post_value('email'), 'UTF-8');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if ($email === '') {
        $errors['email'] = t('validation.required');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = t('validation.email');
    } elseif (mb_strlen($email, 'UTF-8') > 190) {
        $errors['email'] = t('validation.max', ['max' => 190]);
    }

    if ($password === '') {
        $errors['password'] = t('validation.required');
    }

    if ($errors === []) {
        $result = Auth::attempt($email, $password);

        if ($result === 'ok') {
            Flash::add('success', t('auth.logged_in'));
            redirect(Auth::isSuperAdmin() ? 'admin/index.php' : '', 303);
        }

        $errors['form'] = $result === 'throttled' ? t('auth.throttled') : t('auth.invalid');
    }
}

View::render('Features.AcademyCore.Auth.Views.login', [
    'pageTitle' => t('auth.login_title'),
    'metaDescription' => t('auth.login_lead'),
    'errors' => $errors,
    'email' => $email,
], 'auth');
