<?php
// Fix all DB issues for Support module
define('APP_ROOT', 'C:/xampp/htdocs/CRM');
define('BACKEND_PATH', APP_ROOT . '/backend');
require APP_ROOT . '/backend/config/database.php';

try {
    $db = getDB();
    
    // Fix 1: Update status ENUM to support all required statuses
    $db->exec("ALTER TABLE support_tickets MODIFY COLUMN status ENUM('new','open','in_progress','waiting_for_customer','resolved','closed') DEFAULT 'new'");
    echo "✓ Fixed support_tickets.status ENUM\n";
    
    // Fix 2: Update existing records that have old status values
    $db->exec("UPDATE support_tickets SET status = 'open' WHERE status NOT IN ('new','open','in_progress','waiting_for_customer','resolved','closed')");
    echo "✓ Updated old status values\n";
    
    echo "\nAll fixes applied successfully!\n";
    
    // Verify
    $stmt = $db->query("DESCRIBE support_tickets");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
        if ($col['Field'] === 'status') {
            echo "\nStatus column now: " . $col['Type'] . "\n";
        }
    }
    
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
