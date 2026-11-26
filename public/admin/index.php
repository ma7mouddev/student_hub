<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Support\View;
use App\Features\AcademyCore\Activity\ActivityRepository;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Categories\CategoryRepository;
use App\Features\AcademyCore\Posts\PostRepository;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$pdo = Connection::get();

$posts = new PostRepository($pdo);
$categories = new CategoryRepository($pdo);
$activity = new ActivityRepository($pdo);

View::render('Features.AcademyCore.Dashboard.Views.index', [
    'pageTitle' => t('admin.dashboard'),
    'metaDescription' => t('admin.dashboard_lead'),
    'admin' => $admin,
    'stats' => [
        'published' => $posts->countByStatus('published'),
        'drafts' => $posts->countByStatus('draft'),
        'categories' => $categories->countAll(),
    ],
    'recentPosts' => $posts->recentForDashboard(5),
    'activities' => $activity->recent(7),
], 'admin');
