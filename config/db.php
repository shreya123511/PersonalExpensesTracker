<?php
// Database connection settings

// Detect environment
$is_local = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1', 'localhost']) || ($_SERVER['HTTP_HOST'] ?? '') === 'localhost';

if ($is_local) {
    $host = 'localhost';
    $dbname = 'expense_tracker';
    $username = 'root';
    $password = '';
} else {
    $host = 'localhost';
    $dbname = 'np03cs4a240076';
    $username = 'np03cs4a240076';
    $password = '9TQXGwXsRy';
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection Failed! Error: " . $e->getMessage());
}
?>