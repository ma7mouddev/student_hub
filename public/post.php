<?php

declare(strict_types=1);

use App\Core\Database\Connection;
use App\Core\Support\View;
use App\Features\AcademyCore\Posts\PostRepository;

require dirname(__DIR__) . '/app/bootstrap.php';

$id = filter_var(query_value('id'), FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    abort(404);
}

$posts = new PostRepository(Connection::get());
$post = $posts->findPublishedById($id);
if (!is_array($post)) {
    abort(404);
}

$related = $posts->related((int) $post['category_id'], (int) $post['id'], 3);

View::render('Features.AcademyCore.Posts.Views.show', [
    'pageTitle' => localized($post, 'title'),
    'metaDescription' => excerpt(localized($post, 'excerpt'), 155),
    'post' => $post,
    'related' => $related,
], 'public');
