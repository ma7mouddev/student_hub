<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Support\View;
use App\Features\AcademyCore\Auth\Auth;
use App\Features\AcademyCore\Categories\CategoryRepository;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$admin = Auth::requireAdmin('super_admin');
$categories = new CategoryRepository(Connection::get());

View::render('Features.AcademyCore.Categories.Views.index', [
    'pageTitle' => t('admin.categories_title'),
    'metaDescription' => t('admin.categories_lead'),
    'admin' => $admin,
    'categories' => $categories->allWithCounts(),
], 'admin');
