<?php

require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/validator.php';
require_once __DIR__ . '/auth.php';

date_default_timezone_set('UTC');

if (!isset($db)) {
    errorResponse("Database not initialized", 500);
}

