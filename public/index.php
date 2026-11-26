<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Support\View;
use App\Features\AcademyCore\Categories\CategoryRepository;
use App\Features\AcademyCore\Posts\PostRepository;

require dirname(__DIR__) . '/app/bootstrap.php';

$pdo = Connection::get();
$posts = new PostRepository($pdo);
$categoriesRepository = new CategoryRepository($pdo);

$featured = $posts->featured();
$latest = $posts->latest(6);

if (is_array($featured)) {
    $latest = array_values(array_filter(
        $latest,
        static fn (array $post): bool => (int) $post['id'] !== (int) $featured['id']
    ));
}
$latest = array_slice($latest, 0, 3);

$categories = $categoriesRepository->activeWithPublishedCounts();

View::render('Features.AcademyCore.Home.Views.home', [
    'pageTitle' => null,
    'metaDescription' => t('app.description'),
    'featured' => $featured,
    'latest' => $latest,
    'categories' => $categories,
    'stats' => [
        'posts' => $posts->countPublished([]),
        'categories' => count($categories),
    ],
], 'public');
