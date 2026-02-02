<?php
require_once '../config/db.php';
session_start();

echo "<h1>Debug Info</h1>";
echo "Session User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "<br>";
echo "Current Month (PHP): " . date('Y-m') . "<br>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    echo "Users count: " . $stmt->fetch()['count'] . "<br>";

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM budgets");
    echo "Budgets count: " . $stmt->fetch()['count'] . "<br>";

    $stmt = $pdo->query("SELECT * FROM budgets LIMIT 5");
    $rows = $stmt->fetchAll();
    echo "Recent Budgets: <pre>" . print_r($rows, true) . "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>