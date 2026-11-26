<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Auth\TeacherInvitationRepository;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$errors = [];
$old = ['email' => '', 'subject' => '', 'grade' => ''];
$inviteLink = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $old = [
        'email' => mb_strtolower(post_value('email'), 'UTF-8'),
        'subject' => post_value('subject'),
        'grade' => post_value('grade'),
    ];

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email'], 'UTF-8') > 190) {
        $errors['email'] = t('validation.email');
    }
    foreach (['subject', 'grade'] as $field) {
        if ($old[$field] === '') {
            $errors[$field] = t('validation.required');
        } elseif (mb_strlen($old[$field], 'UTF-8') > 120) {
            $errors[$field] = t('validation.max', ['max' => 120]);
        }
    }

    if ($errors === []) {
        $token = bin2hex(random_bytes(32));
        (new TeacherInvitationRepository(Connection::get()))->create(
            $old['email'], $old['subject'], $old['grade'], $token, (int) $admin['id']
        );
        AuditLogger::log((int) $admin['id'], 'teacher.invited', $old['email']);
        Flash::add('success', t('teachers.created'));
        $inviteLink = url('teacher-activate.php?token=' . rawurlencode($token));
    }
}

View::render('Features.AcademyCore.Auth.Views.teachers', [
    'pageTitle' => t('teachers.title'),
    'metaDescription' => t('teachers.lead'),
    'admin' => $admin,
    'old' => $old,
    'errors' => $errors,
    'inviteLink' => $inviteLink,
], 'admin');
