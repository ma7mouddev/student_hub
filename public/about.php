<?php

declare(strict_types=1);

use App\Core\Support\View;

require dirname(__DIR__) . '/app/bootstrap.php';

View::render('Features.AcademyCore.Pages.Views.about', [
    'pageTitle' => t('about.title'),
    'metaDescription' => t('about.lead'),
], 'public');
