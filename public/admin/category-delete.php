<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Categories\CategoryRepository;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$repository = new CategoryRepository(Connection::get());

$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$id = filter_var($isPost ? post_value('id') : query_value('id'), FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    abort(404, t('admin.category_missing'));
}

$category = $repository->findById($id);
if (!is_array($category)) {
    abort(404, t('admin.category_missing'));
}

$postCount = $repository->countPosts($id);

if ($isPost) {
    verify_csrf();

    if ($postCount > 0) {
        Flash::add('error', t('admin.category_has_posts', [
            'name' => localized($category, 'name'),
            'count' => $postCount,
        ]));
        redirect('admin/categories.php', 303);
    }

    $repository->delete($id);
    AuditLogger::log((int) $admin['id'], 'category.deleted', (string) $category['name_ar']);
    Flash::add('success', t('admin.deleted_category'));
    redirect('admin/categories.php', 303);
}

View::render('Features.AcademyCore.Categories.Views.delete', [
    'pageTitle' => t('admin.delete_category_title'),
    'metaDescription' => t('admin.delete_category_warning'),
    'admin' => $admin,
    'category' => $category,
    'postCount' => $postCount,
], 'admin');
