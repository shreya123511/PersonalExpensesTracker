<?php
// Deletion script

session_start();
require_once '../config/db.php';

// Check session and ID
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Perform deletion
$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");

if ($stmt->execute([$id, $user_id])) {
    // Go back to previous page
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        // Fallback to dashboard
        header("Location: index.php");
    }
} else {
    // Error handle
    echo "Could not delete this item. Please try again.";
}
exit;
?>