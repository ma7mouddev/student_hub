<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Support\Flash;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Posts\PostRepository;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$pdo = Connection::get();
$posts = new PostRepository($pdo);

$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$id = filter_var($isPost ? post_value('id') : query_value('id'), FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    abort(404, t('admin.post_missing'));
}

$post = $posts->findById($id);
if (!is_array($post)) {
    abort(404, t('admin.post_missing'));
}

if ($isPost) {
    verify_csrf();
    $posts->delete($id);
    AuditLogger::log((int) $admin['id'], 'post.deleted', (string) $post['title_ar']);
    Flash::add('success', t('admin.deleted_post'));
    redirect('admin/posts.php', 303);
}

View::render('Features.AcademyCore.Posts.Views.delete', [
    'pageTitle' => t('admin.delete_post_title'),
    'metaDescription' => t('admin.delete_post_warning'),
    'admin' => $admin,
    'post' => $post,
], 'admin');
