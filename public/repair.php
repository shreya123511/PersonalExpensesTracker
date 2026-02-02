<?php
require 'c:/xampp/htdocs/project_root/config/db.php';

echo "REPAIRING BUDGETS...\n";
$current_month = date('Y-m');
$stmt = $pdo->prepare("UPDATE budgets SET month = ? WHERE month = '' OR month IS NULL");
$stmt->execute([$current_month]);
echo "Updated " . $stmt->rowCount() . " rows to $current_month.\n";

echo "VERIFYING DATA...\n";
$stmt = $pdo->query("SELECT * FROM budgets");
$budgets = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($budgets as $b) {
    echo "ID: {$b['id']}, Category: {$b['category']}, Month: '{$b['month']}'\n";
}

echo "CHECKING CATEGORIES...\n";
// The user might be getting confused by category names if they don't match exactly.
// Check add.php vs budgets.php category values.
?>