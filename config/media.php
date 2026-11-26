<?php

declare(strict_types=1);

/*
 * Curated, locally hosted cover images. Restricting the cover to this
 * allowlist removes the file-upload attack surface from the Academy Core.
 * Sources and licences are recorded in docs/ASSETS_AND_IMAGE_CREDITS.md.
 */
return [
    'covers' => [
        'study' => [
            'file' => 'img/hero.jpg',
            'label' => 'media.cover.study',
            'alt' => 'media.cover.study_alt',
        ],
        'books' => [
            'file' => 'img/books.jpg',
            'label' => 'media.cover.books',
            'alt' => 'media.cover.books_alt',
        ],
        'coding' => [
            'file' => 'img/coding.jpg',
            'label' => 'media.cover.coding',
            'alt' => 'media.cover.coding_alt',
        ],
        'graduation' => [
            'file' => 'img/library.jpg',
            'label' => 'media.cover.graduation',
            'alt' => 'media.cover.graduation_alt',
        ],
    ],
    'default_cover' => 'books',
    'upload' => [
        'directory' => 'uploads/covers',
        'max_bytes' => 4 * 1024 * 1024,
        'mime_types' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
    ],
];
