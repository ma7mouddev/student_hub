<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Categories\CategoryRepository;
use App\Features\AcademyCore\Categories\CategoryValidator;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$pdo = Connection::get();
$repository = new CategoryRepository($pdo);

$old = [
    'name_ar' => '',
    'name_en' => '',
    'slug' => '',
    'description_ar' => '',
    'description_en' => '',
    'accent' => 'gold',
    'status' => 'active',
    'sort_order' => '0',
];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $validator = new CategoryValidator($repository);
    $result = $validator->validate($_POST);
    $errors = $result['errors'];
    $old = $result['data'];

    if ($errors === []) {
        $repository->create($old);
        AuditLogger::log((int) $admin['id'], 'category.created', (string) $old['name_ar']);
        Flash::add('success', t('admin.created_category'));
        redirect('admin/categories.php', 303);
    }
}

View::render('Features.AcademyCore.Categories.Views.create', [
    'pageTitle' => t('admin.add_category'),
    'metaDescription' => t('admin.categories_lead'),
    'admin' => $admin,
    'old' => $old,
    'errors' => $errors,
], 'admin');
