<?php

declare(strict_types=1);

namespace App\Core\Support;

final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $view, array $data = [], string $layout = 'public'): void
    {
        $viewPath = APP_ROOT . '/app/' . str_replace('.', '/', $view) . '.php';
        $layoutPath = APP_ROOT . '/app/Shared/Layouts/' . $layout . '.php';

        if (!is_file($viewPath)) {
            throw new \RuntimeException('View not found: ' . $view);
        }
        if (!is_file($layoutPath)) {
            throw new \RuntimeException('Layout not found: ' . $layout);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewPath;
        $content = (string) ob_get_clean();
        require $layoutPath;
    }
}
