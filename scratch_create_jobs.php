<?php
require_once __DIR__ . '/backend/config/database.php';

$sql = "
CREATE TABLE IF NOT EXISTS jobs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  queue VARCHAR(32) NOT NULL,
  org_id INT UNSIGNED NULL,
  payload MEDIUMTEXT NOT NULL,
  status ENUM('queued','running','done','dead') NOT NULL DEFAULT 'queued',
  attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  run_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  locked_at DATETIME NULL,
  last_error TEXT NULL,
  dedupe_key CHAR(64) NULL,
  UNIQUE KEY uq_dedupe (dedupe_key),
  KEY idx_pick (queue, status, run_at)
) ENGINE=InnoDB;
";

try {
    getDB()->exec($sql);
    echo "Jobs table created successfully!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
