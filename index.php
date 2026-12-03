<?php
// ============================================================
//  etromo — Front Controller
//  All requests pass through here
// ============================================================

define('APP_ROOT', __DIR__);

require_once __DIR__ . '/backend/config/app.php';
require_once __DIR__ . '/backend/config/database.php';
require_once __DIR__ . '/backend/routes/web.php';
