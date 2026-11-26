<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Categories\CategoryRepository;
use App\Features\AcademyCore\Posts\PostRepository;
use App\Features\AcademyCore\Posts\PostImageUploader;
use App\Features\AcademyCore\Posts\PostValidator;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$pdo = Connection::get();

$id = filter_var(query_value('id'), FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    abort(404, t('admin.post_missing'));
}

$posts = new PostRepository($pdo);
$post = $posts->findById($id);
if (!is_array($post)) {
    abort(404, t('admin.post_missing'));
}

$categoriesRepository = new CategoryRepository($pdo);
$categories = $categoriesRepository->allWithCounts();
$old = $post;
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $validator = new PostValidator($posts, $categoriesRepository);
    $result = $validator->validate($_POST, $post);
    $errors = $result['errors'];
    $old = $result['data'];

    $upload = (new PostImageUploader())->store(isset($_FILES['cover_image_upload']) && is_array($_FILES['cover_image_upload']) ? $_FILES['cover_image_upload'] : null);
    if ($upload['error'] !== null) {
        $errors['cover_image'] = $upload['error'];
    } elseif ($upload['path'] !== null) {
        $old['cover_image'] = $upload['path'];
    }

    if ($errors === []) {
        $posts->update($id, $old);
        AuditLogger::log((int) $admin['id'], 'post.updated', (string) $old['title_ar']);
        Flash::add('success', t('admin.updated_post'));
        redirect('admin/posts.php', 303);
    }
}

View::render('Features.AcademyCore.Posts.Views.form', [
    'pageTitle' => t('admin.form_edit_post'),
    'metaDescription' => t('admin.posts_lead'),
    'admin' => $admin,
    'mode' => 'edit',
    'action' => url('admin/post-edit.php?id=' . $id),
    'post' => $post,
    'old' => $old,
    'errors' => $errors,
    'categories' => $categories,
], 'admin');
