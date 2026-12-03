<?php
require 'C:/xampp/htdocs/CRM/backend/config/database.php';
require 'C:/xampp/htdocs/CRM/backend/controllers/SupportController.php';

session_start();
$_SESSION['user_id'] = 1;
$_SESSION['org_id'] = 1; // Or whatever is needed for TenantScope

$support = new SupportController();
$support->getNotifications();
