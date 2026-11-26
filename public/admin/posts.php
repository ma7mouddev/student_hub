<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Support\Config;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Categories\CategoryRepository;
use App\Features\AcademyCore\Posts\PostRepository;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$pdo = Connection::get();

$posts = new PostRepository($pdo);
$categoriesRepository = new CategoryRepository($pdo);

$status = query_value('status');
if (!in_array($status, ['published', 'draft'], true)) {
    $status = '';
}
$categorySlug = mb_substr(query_value('category'), 0, 140, 'UTF-8');
$query = mb_substr(query_value('q'), 0, 80, 'UTF-8');

$page = filter_var(query_value('page', '1'), FILTER_VALIDATE_INT);
$page = $page === false ? 1 : max(1, $page);
$perPage = max(1, (int) Config::get('app.admin.posts_per_page', 10));

$filters = [
    'status' => $status,
    'category' => $categorySlug,
    'q' => $query,
];

$total = $posts->countAdmin($filters);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$items = $posts->adminList($filters, $perPage, ($page - 1) * $perPage);
$categories = $categoriesRepository->allWithCounts();

View::render('Features.AcademyCore.Posts.Views.admin-index', [
    'pageTitle' => t('admin.posts_title'),
    'metaDescription' => t('admin.posts_lead'),
    'admin' => $admin,
    'posts' => $items,
    'categories' => $categories,
    'status' => $status,
    'categorySlug' => $categorySlug,
    'query' => $query,
    'total' => $total,
    'page' => $page,
    'pages' => $pages,
], 'admin');
