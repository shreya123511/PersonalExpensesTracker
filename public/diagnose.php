<?php
require 'c:/xampp/htdocs/project_root/config/db.php';
echo "--- TABLE STRUCTURE ---\n";
$stmt = $pdo->query('DESCRIBE budgets');
print_r($stmt->fetchAll());
echo "\n--- TABLE CONTENT ---\n";
$stmt = $pdo->query('SELECT * FROM budgets');
print_r($stmt->fetchAll());
echo "\n--- UNIQUE INDEXES ---\n";
$stmt = $pdo->query('SHOW INDEX FROM budgets WHERE Non_unique = 0');
print_r($stmt->fetchAll());
?>