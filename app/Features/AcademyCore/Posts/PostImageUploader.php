<?php

declare(strict_types=1);

namespace App\Features\AcademyCore\Posts;

use App\Core\Support\Config;

final class PostImageUploader
{
    /** @param array<string, mixed>|null $file @return array{path: string|null, error: string|null} */
    public function store(?array $file): array
    {
        if ($file === null || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['path' => null, 'error' => null];
        }
        if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['path' => null, 'error' => t('media.upload_failed')];
        }

        $maxBytes = (int) Config::get('media.upload.max_bytes', 4 * 1024 * 1024);
        if ((int) ($file['size'] ?? 0) < 1 || (int) $file['size'] > $maxBytes) {
            return ['path' => null, 'error' => t('media.upload_size')];
        }

        $temporary = (string) ($file['tmp_name'] ?? '');
        if ($temporary === '' || !is_uploaded_file($temporary)) {
            return ['path' => null, 'error' => t('media.upload_failed')];
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($temporary);
        $types = Config::get('media.upload.mime_types', []);
        $extension = is_array($types) && is_string($mime) ? ($types[$mime] ?? null) : null;
        if (!is_string($extension)) {
            return ['path' => null, 'error' => t('media.upload_type')];
        }

        $directory = (string) Config::get('media.upload.directory', 'uploads/covers');
        $targetDirectory = PUBLIC_ROOT . '/' . trim($directory, '/\\');
        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0755, true) && !is_dir($targetDirectory)) {
            return ['path' => null, 'error' => t('media.upload_failed')];
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($temporary, $targetDirectory . '/' . $filename)) {
            return ['path' => null, 'error' => t('media.upload_failed')];
        }

        return ['path' => trim($directory, '/\\') . '/' . $filename, 'error' => null];
    }
}
