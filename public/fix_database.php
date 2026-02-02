<?php
// Database fixer for server
require_once '../config/db.php';

echo "<h1>School Server Database Fix</h1>";

try {
    // 1. Apply the VARCHAR fix
    $sql = "ALTER TABLE transactions MODIFY account_type VARCHAR(50) DEFAULT 'Cash'";
    $pdo->exec($sql);
    echo "<p style='color:green'>SUCCESS: Database structure updated.</p>";

    // 2. Verify we can see the table
    $stmt = $pdo->query("DESCRIBE transactions");
    $columns = $stmt->fetchAll();
    echo "<h3>Verified Table Structure:</h3><ul>";
    foreach ($columns as $col) {
        $typeStr = ($col['Field'] == 'account_type' && strpos($col['Type'], 'varchar') !== false)
            ? "<b>" . $col['Type'] . " (FIXED)</b>"
            : $col['Type'];
        echo "<li>" . $col['Field'] . ": " . $typeStr . "</li>";
    }
    echo "</ul>";

    echo "<p style='margin-top:20px; font-weight:bold;'>Database is now 100% Ready! You can delete this file and start adding data.</p>";

} catch (Exception $e) {
    echo "<p style='color:red'>ERROR: Could not fix database. Details: " . $e->getMessage() . "</p>";
    echo "<p>Are you sure you uploaded the new <b>config/db.php</b> file first?</p>";
}

echo "<hr><p><a href='index.php'>Go to Dashboard</a></p>";
?>