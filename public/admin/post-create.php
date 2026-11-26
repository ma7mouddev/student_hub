<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Security\AuditLogger;
use App\Core\Support\Config;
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

$posts = new PostRepository($pdo);
$categoriesRepository = new CategoryRepository($pdo);
$categories = $categoriesRepository->allWithCounts();

$requestedCategory = mb_substr(query_value('category'), 0, 140, 'UTF-8');
$selectedCategory = 0;
foreach ($categories as $category) {
    if ((string) $category['slug'] === $requestedCategory) {
        $selectedCategory = (int) $category['id'];
        break;
    }
}

$old = [
    'category_id' => $selectedCategory,
    'title_ar' => '',
    'title_en' => '',
    'slug' => '',
    'excerpt_ar' => '',
    'excerpt_en' => '',
    'body_ar' => '',
    'body_en' => '',
    'cover_key' => (string) Config::get('media.default_cover', 'books'),
    'cover_image' => '',
    'cover_image_url' => '',
    'reading_minutes' => '5',
    'status' => 'draft',
    'is_featured' => 0,
    'published_at' => null,
];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $validator = new PostValidator($posts, $categoriesRepository);
    $result = $validator->validate($_POST);
    $errors = $result['errors'];
    $old = $result['data'];

    $upload = (new PostImageUploader())->store(isset($_FILES['cover_image_upload']) && is_array($_FILES['cover_image_upload']) ? $_FILES['cover_image_upload'] : null);
    if ($upload['error'] !== null) {
        $errors['cover_image'] = $upload['error'];
    } elseif ($upload['path'] !== null) {
        $old['cover_image'] = $upload['path'];
    }

    if ($errors === []) {
        $id = $posts->create($old);
        AuditLogger::log((int) $admin['id'], 'post.created', (string) $old['title_ar']);
        Flash::add('success', t('admin.created_post'));
        redirect('admin/posts.php', 303);
    }
}

View::render('Features.AcademyCore.Posts.Views.form', [
    'pageTitle' => t('admin.form_create_post'),
    'metaDescription' => t('admin.posts_lead'),
    'admin' => $admin,
    'mode' => 'create',
    'action' => url('admin/post-create.php'),
    'post' => null,
    'old' => $old,
    'errors' => $errors,
    'categories' => $categories,
], 'admin');
