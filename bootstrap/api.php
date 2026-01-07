<?php

declare(strict_types=1);

$context = PHP_SAPI === 'cli' ? 'cli-hal-api-app' : 'hal-api-app';
require __DIR__ . '/bootstrap.php';
