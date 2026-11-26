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

$id = filter_var(query_value('id'), FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    abort(404, t('admin.category_missing'));
}

$category = $repository->findById($id);
if (!is_array($category)) {
    abort(404, t('admin.category_missing'));
}

$old = $category;
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $validator = new CategoryValidator($repository);
    $result = $validator->validate($_POST, $id);
    $errors = $result['errors'];
    $old = $result['data'];

    if ($errors === []) {
        $repository->update($id, $old);
        AuditLogger::log((int) $admin['id'], 'category.updated', (string) $old['name_ar']);
        Flash::add('success', t('admin.updated_category'));
        redirect('admin/categories.php', 303);
    }
}

View::render('Features.AcademyCore.Categories.Views.edit', [
    'pageTitle' => t('admin.edit_category'),
    'metaDescription' => t('admin.categories_lead'),
    'admin' => $admin,
    'category' => $category,
    'old' => $old,
    'errors' => $errors,
], 'admin');
