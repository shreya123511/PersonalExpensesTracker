<?php
require 'c:/xampp/htdocs/project_root/config/db.php';
$tables = ['users', 'budgets', 'transactions'];
foreach ($tables as $table) {
    $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    echo "Table '$table' has $count rows.\n";
}

$stmt = $pdo->query("SHOW CREATE TABLE budgets");
$create = $stmt->fetch(PDO::FETCH_ASSOC);
echo "\n--- CREATE TABLE budgets ---\n";
echo $create['Create Table'] . "\n";

echo "\n--- CONTENT OF budgets ---\n";
$stmt = $pdo->query("SELECT * FROM budgets");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    print_r($row);
}
?>