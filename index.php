<?php

declare(strict_types=1);

/*
 * Friendly project-root entry point. Public assets and executable page
 * controllers remain in /public so application code and runtime files are
 * never exposed when Apache is configured correctly.
 */
$publicIndex = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicIndex;
$_SERVER['SCRIPT_NAME'] = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? ''))), '/') . '/public/index.php';

require $publicIndex;
