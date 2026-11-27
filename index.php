<?php

declare(strict_types=1);

/*
 * Friendly project-root entry point.
 *
 * The real page controllers live in public/. This file lets the site open at:
 *   http://localhost/Student_Learning_Hub/
 *
 * SCRIPT_NAME is left unchanged so Url::base() detects the project folder
 * (/Student_Learning_Hub) instead of the /public folder.
 */
$publicIndex = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicIndex;

require $publicIndex;
