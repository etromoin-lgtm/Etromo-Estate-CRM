<?php
// Test lifecycle
//
//
//
require_once __DIR__ . '/backend/config/app.php';
require_once __DIR__ . '/backend/config/database.php';
//
//
//
//
//
$x = 1;
//
require_once __DIR__ . '/backend/middleware/auth.php';
echo "Test Lifecycle";
