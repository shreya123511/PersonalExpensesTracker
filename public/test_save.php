<?php
// Save diagnostic tool
require_once '../config/db.php';
session_start();

echo "<h1>Save Diagnostic Tool</h1>";

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    die("<p style='color:red'>You are not logged in! <a href='login.php'>Login here</a></p>");
} else {
    echo "<p style='color:green'>Logged in as ID: " . $_SESSION['user_id'] . "</p>";
}

// 2. Check Database Table
try {
    $stmt = $pdo->query("DESCRIBE transactions");
    $columns = $stmt->fetchAll();
    echo "<h3>Database Table 'transactions' found.</h3>";
    echo "<ul>";
    foreach ($columns as $col) {
        echo "<li>" . $col['Field'] . " (" . $col['Type'] . ")</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    die("<p style='color:red'>Transactions table missing or broken: " . $e->getMessage() . "</p>");
}

// 3. Test a dummy save
echo "<h3>Testing a Dummy Save...</h3>";
try {
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, title, amount, type, category, account, account_type, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $test_data = [$_SESSION['user_id'], "Test Item", 1.00, "expense", "Other", "Cash", "Cash", date('Y-m-d')];
    $stmt->execute($test_data);
    $last_id = $pdo->lastInsertId();
    echo "<p style='color:green'>SUCCESS! Data saved. ID: $last_id</p>";

    // Cleanup the test data
    $pdo->exec("DELETE FROM transactions WHERE id = $last_id");
    echo "<p>Test data cleaned up.</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>SAVE FAILED! Error: " . $e->getMessage() . "</p>";
}

echo "<hr><p><a href='index.php'>Go back to Dashboard</a></p>";
?>