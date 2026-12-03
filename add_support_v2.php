<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}
require 'C:/xampp/htdocs/CRM/backend/config/database.php';
try {
    $db = getDB();
    $db->exec("
        ALTER TABLE support_tickets 
        ADD COLUMN issue_type VARCHAR(100) AFTER org_id,
        ADD COLUMN priority VARCHAR(50) AFTER issue_type,
        ADD COLUMN subject VARCHAR(255) AFTER priority,
        ADD COLUMN attachment VARCHAR(255) AFTER problem;

        ALTER TABLE developer_notifications
        ADD COLUMN audience_type VARCHAR(50) DEFAULT 'all' AFTER id,
        ADD COLUMN target_id INT NULL AFTER audience_type,
        ADD COLUMN notification_type VARCHAR(100) AFTER target_id;

        CREATE TABLE IF NOT EXISTS support_ticket_replies (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ticket_id INT NOT NULL,
            sender_type ENUM('developer', 'admin') NOT NULL,
            sender_id INT NULL,
            message TEXT NOT NULL,
            attachment VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE
        );
    ");
    echo "Schema updated successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
