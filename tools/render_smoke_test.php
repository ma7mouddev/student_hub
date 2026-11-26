<?php

declare(strict_types=1);

/*
 * Database-free view smoke test.
 *
 * It boots the real application, supplies representative data, and renders
 * every view/layout pair. This catches undefined variables, broken partials
 * and template syntax errors without touching MySQL. Run:
 *   php tools/render_smoke_test.php
 */

$_SERVER['SCRIPT_NAME'] = '/Student_Learning_Hub/public/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/public/index.php';
$_SERVER['REQUEST_URI'] = '/Student_Learning_Hub/public/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Support\View;
use App\Shared\Localization\Translator;

$post = [
    'id' => 1,
    'category_id' => 1,
    'title_ar' => 'كيف تقرأ نصًا تقنيًا دون أن تتوه؟',
    'title_en' => 'How to read a technical text',
    'slug' => 'how-to-read-a-technical-text',
    'excerpt_ar' => 'طريقة عملية لقراءة النص التقني على ثلاث مراحل.',
    'excerpt_en' => 'A practical three-pass method for technical reading.',
    'body_ar' => "## ابدأ بالسؤال\n\nاقرأ السؤال قبل التفاصيل.\n\n- الجولة الأولى\n- الجولة الثانية\n\nثم اكتب ما تعلمته.",
    'body_en' => "## Start with the question\n\nRead the question before the details.\n\n- First pass\n- Second pass\n\nThen write what you learned.",
    'cover_key' => 'study',
    'reading_minutes' => 6,
    'status' => 'published',
    'is_featured' => 1,
    'published_at' => '2026-11-24 09:00:00',
    'created_at' => '2026-11-20 09:00:00',
    'updated_at' => '2026-11-24 09:00:00',
    'category_name_ar' => 'مهارات الدراسة',
    'category_name_en' => 'Study Skills',
    'category_slug' => 'study-skills',
    'category_accent' => 'gold',
];

$category = [
    'id' => 1,
    'name_ar' => 'مهارات الدراسة',
    'name_en' => 'Study Skills',
    'slug' => 'study-skills',
    'description_ar' => 'استراتيجيات عملية للقراءة والمراجعة.',
    'description_en' => 'Practical strategies for reading and review.',
    'accent' => 'gold',
    'status' => 'active',
    'sort_order' => 10,
    'post_count' => 3,
    'created_at' => '2026-11-20 09:00:00',
    'updated_at' => '2026-11-20 09:00:00',
];

$admin = [
    'id' => 1,
    'name' => 'SLH Administrator',
    'email' => 'admin@slh.local',
    'password_hash' => '$argon2id$v=19$m=65536,t=4,p=1$VzhJeVoydlY3SE9IWVM0TA$yYRuxJHh/n1a7YaePdqi3V5ky1OXjFzctF4hjlUG/y4',
    'role' => 'super_admin',
    'status' => 'active',
    'must_change_password' => 1,
    'last_login_at' => null,
];

$cases = [
    'home' => ['Features.AcademyCore.Home.Views.home', [
        'pageTitle' => null,
        'featured' => $post,
        'latest' => [$post],
        'categories' => [$category],
        'stats' => ['posts' => 1, 'categories' => 1],
    ], 'public'],
    'posts' => ['Features.AcademyCore.Posts.Views.index', [
        'pageTitle' => t('posts.title'),
        'posts' => [$post],
        'categories' => [$category],
        'category' => null,
        'query' => '',
        'total' => 1,
        'page' => 1,
        'pages' => 1,
    ], 'public'],
    'post' => ['Features.AcademyCore.Posts.Views.show', [
        'pageTitle' => t('posts.title'),
        'post' => $post,
        'related' => [$post],
    ], 'public'],
    'about' => ['Features.AcademyCore.Pages.Views.about', [
        'pageTitle' => t('about.title'),
    ], 'public'],
    'login' => ['Features.AcademyCore.Auth.Views.login', [
        'pageTitle' => t('auth.login_title'),
        'errors' => ['email' => t('validation.email')],
        'email' => 'admin@slh.local',
    ], 'auth'],
    'dashboard' => ['Features.AcademyCore.Dashboard.Views.index', [
        'pageTitle' => t('admin.dashboard'),
        'admin' => $admin,
        'stats' => ['published' => 1, 'drafts' => 0, 'categories' => 1],
        'recentPosts' => [$post],
        'activities' => [[
            'id' => 1,
            'action' => 'post.created',
            'subject' => 'كيف تقرأ نصًا تقنيًا؟',
            'created_at' => '2026-11-24 09:00:00',
            'admin_name' => 'SLH Administrator',
        ]],
    ], 'admin'],
    'admin-posts' => ['Features.AcademyCore.Posts.Views.admin-index', [
        'pageTitle' => t('admin.posts_title'),
        'admin' => $admin,
        'posts' => [$post],
        'categories' => [$category],
        'status' => '',
        'categorySlug' => '',
        'query' => '',
        'total' => 1,
        'page' => 1,
        'pages' => 1,
    ], 'admin'],
    'post-form' => ['Features.AcademyCore.Posts.Views.form', [
        'pageTitle' => t('admin.form_create_post'),
        'admin' => $admin,
        'mode' => 'create',
        'action' => url('admin/post-create.php'),
        'post' => null,
        'old' => array_merge($post, ['published_at' => null]),
        'errors' => ['title_ar' => t('validation.required')],
        'categories' => [$category],
    ], 'admin'],
    'post-delete' => ['Features.AcademyCore.Posts.Views.delete', [
        'pageTitle' => t('admin.delete_post_title'),
        'admin' => $admin,
        'post' => $post,
    ], 'admin'],
    'categories' => ['Features.AcademyCore.Categories.Views.index', [
        'pageTitle' => t('admin.categories_title'),
        'admin' => $admin,
        'categories' => [$category],
    ], 'admin'],
    'category-form' => ['Features.AcademyCore.Categories.Views.create', [
        'pageTitle' => t('admin.add_category'),
        'admin' => $admin,
        'old' => $category,
        'errors' => [],
    ], 'admin'],
    'category-edit' => ['Features.AcademyCore.Categories.Views.edit', [
        'pageTitle' => t('admin.edit_category'),
        'admin' => $admin,
        'category' => $category,
        'old' => $category,
        'errors' => [],
    ], 'admin'],
    'category-delete' => ['Features.AcademyCore.Categories.Views.delete', [
        'pageTitle' => t('admin.delete_category_title'),
        'admin' => $admin,
        'category' => $category,
        'postCount' => 0,
    ], 'admin'],
    'password' => ['Features.AcademyCore.Auth.Views.password', [
        'pageTitle' => t('auth.password_title'),
        'admin' => $admin,
        'errors' => [],
    ], 'admin'],
    'error' => ['Features.AcademyCore.Errors.Views.error', [
        'status' => 404,
        'message' => t('errors.not_found'),
        'reference' => 'TEST1234',
        'debugDetail' => null,
    ], 'error'],
    'setup' => ['Features.AcademyCore.Errors.Views.setup', [
        'status' => 503,
        'message' => t('errors.setup'),
        'reference' => 'TEST1234',
        'debugDetail' => null,
    ], 'error'],
];

$failures = 0;
$locales = ['ar', 'en'];

foreach ($locales as $locale) {
    Translator::boot(['ar', 'en'], 'ar', $locale);
    echo "Locale: {$locale}\n";

    foreach ($cases as $name => [$view, $data, $layout]) {
        ob_start();
        try {
            View::render($view, $data, $layout);
            $html = (string) ob_get_clean();
            $length = strlen($html);
            $ok = $length > 400 && str_contains($html, '<!doctype html>');

            if (!$ok) {
                $failures++;
                echo "  FAIL {$name}: output too short ({$length} bytes)\n";
                continue;
            }

            echo "  PASS {$name} ({$length} bytes)\n";
        } catch (Throwable $exception) {
            ob_end_clean();
            $failures++;
            echo "  FAIL {$name}: {$exception->getMessage()} at {$exception->getFile()}:{$exception->getLine()}\n";
        }
    }
}

if ($failures > 0) {
    echo "\n{$failures} view test(s) failed.\n";
    exit(1);
}

echo "\nAll view smoke tests passed.\n";
