<?php

declare(strict_types=1);

namespace App\Core\Support;

use App\Core\Support\SetupException;
use App\Core\Support\View;
use Throwable;

final class ErrorHandler
{
    private static bool $handled = false;

    public static function register(string $logDirectory, bool $debug = false): void
    {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);

        if (!is_dir($logDirectory)) {
            @mkdir($logDirectory, 0775, true);
        }
        ini_set('error_log', $logDirectory . '/php-error.log');

        set_exception_handler(static function (Throwable $exception) use ($debug): void {
            self::handle($exception, $debug);
        });

        register_shutdown_function(static function (): void {
            $error = error_get_last();
            if ($error === null || self::$handled) {
                return;
            }

            $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
            if (in_array($error['type'], $fatalTypes, true)) {
                self::handle(
                    new \ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']),
                    false
                );
            }
        });
    }

    public static function handle(Throwable $exception, bool $debug = false): void
    {
        if (self::$handled) {
            return;
        }
        self::$handled = true;

        $reference = strtoupper(bin2hex(random_bytes(4)));
        error_log(json_encode([
            'reference' => $reference,
            'type' => $exception::class,
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: 'Unserialisable exception');

        if (headers_sent()) {
            echo 'An unexpected error occurred. Reference: ' . htmlspecialchars($reference, ENT_QUOTES, 'UTF-8');
            return;
        }

        $isSetup = $exception instanceof SetupException;
        http_response_code($isSetup ? 503 : 500);

        try {
            $view = $isSetup
                ? 'Features.AcademyCore.Errors.Views.setup'
                : 'Features.AcademyCore.Errors.Views.error';

            View::render($view, [
                'status' => $isSetup ? 503 : 500,
                'reference' => $reference,
                'message' => $isSetup
                    ? t('errors.setup')
                    : t('errors.500'),
                'debugDetail' => $debug ? $exception->getMessage() : null,
            ], 'error');
        } catch (Throwable $inner) {
            error_log('Error page failed: ' . $inner->getMessage());
            echo '<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8">'
                . '<title>خطأ غير متوقع</title><body style="font-family:Tahoma;padding:3rem">'
                . '<h1>حدث خطأ غير متوقع</h1><p>المرجع: ' . htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') . '</p>'
                . '</body></html>';
        }
    }
}
