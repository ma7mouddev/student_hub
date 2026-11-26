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
            'file' => 'assets/img/hero.jpg',
            'label' => 'media.cover.study',
            'alt' => 'media.cover.study_alt',
        ],
        'books' => [
            'file' => 'assets/img/books.jpg',
            'label' => 'media.cover.books',
            'alt' => 'media.cover.books_alt',
        ],
        'coding' => [
            'file' => 'assets/img/coding.jpg',
            'label' => 'media.cover.coding',
            'alt' => 'media.cover.coding_alt',
        ],
        'graduation' => [
            'file' => 'assets/img/library.jpg',
            'label' => 'media.cover.graduation',
            'alt' => 'media.cover.graduation_alt',
        ],
    ],
    'default_cover' => 'books',
];
