<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Support\Config;
use App\Core\Support\View;
use App\Features\AcademyCore\Categories\CategoryRepository;
use App\Features\AcademyCore\Posts\PostRepository;

require dirname(__DIR__) . '/app/bootstrap.php';

$pdo = Connection::get();
$posts = new PostRepository($pdo);
$categoriesRepository = new CategoryRepository($pdo);

$query = mb_substr(query_value('q'), 0, 80, 'UTF-8');
$categorySlug = mb_substr(query_value('category'), 0, 140, 'UTF-8');

$category = null;
if ($categorySlug !== '') {
    $category = $categoriesRepository->findActiveBySlug($categorySlug);
    if (!is_array($category)) {
        abort(404);
    }
}

$page = filter_var(query_value('page', '1'), FILTER_VALIDATE_INT);
$page = $page === false ? 1 : max(1, $page);
$perPage = max(1, (int) Config::get('app.admin.public_posts_per_page', 6));

$filters = [
    'q' => $query,
    'category' => $categorySlug,
];

$total = $posts->countPublished($filters);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$items = $posts->published($filters, $perPage, $offset);
$categories = $categoriesRepository->activeWithPublishedCounts();

View::render('Features.AcademyCore.Posts.Views.index', [
    'pageTitle' => t('posts.title'),
    'metaDescription' => t('posts.lead'),
    'posts' => $items,
    'categories' => $categories,
    'category' => $category,
    'query' => $query,
    'total' => $total,
    'page' => $page,
    'pages' => $pages,
], 'public');
