<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\Password;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\AdminRepository;
use App\Features\AcademyCore\Auth\TeacherInvitationRepository;

require dirname(__DIR__) . '/app/bootstrap.php';

$token = query_value('token');
$repository = new TeacherInvitationRepository(Connection::get());
$invite = $token !== '' ? $repository->findActive($token) : null;
if (!is_array($invite)) {
    abort(404, t('teachers.invalid_link'));
}

$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if (mb_strlen($password, 'UTF-8') < (int) config('security.password_min_length', 12)) {
        $errors['password'] = t('validation.min', ['min' => (int) config('security.password_min_length', 12)]);
    }

    if ($errors === []) {
        $pdo = Connection::get();
        $pdo->beginTransaction();
        try {
            $adminRepository = new AdminRepository($pdo);
            if ($adminRepository->findByEmail((string) $invite['email']) !== null) {
                throw new \RuntimeException('An account already exists for this email.');
            }
            $adminRepository->createTeacher((string) $invite['email'], Password::hash($password));
            $repository->accept((int) $invite['id']);
            $pdo->commit();
            Flash::add('success', t('teachers.activated'));
            redirect('login.php', 303);
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['form'] = t('teachers.invalid_link');
        }
    }
}

View::render('Features.AcademyCore.Auth.Views.teacher-activate', [
    'pageTitle' => t('teachers.activate_title'),
    'metaDescription' => t('teachers.activate_lead'),
    'errors' => $errors,
    'token' => $token,
    'invite' => $invite,
], 'auth');
