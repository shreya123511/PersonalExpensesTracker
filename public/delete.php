<?php
/**
 * DELETE SCRIPT
 * This script removes an item from the database.
 * It doesn't have a UI of its own; it just runs the logic and sends you back.
 */

session_start();
require_once '../config/db.php';

// If no item ID is provided or if the user isn't logged in, go to the dashboard
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/**
 * DELETE WITH SAFETY CHECK
 * We only delete the item if it belongs to the logged-in user.
 */
$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");

if ($stmt->execute([$id, $user_id])) {
    // After deleting, send the user back to the page they were on before
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        // If we can't tell where they came from, just go to the dashboard
        header("Location: index.php");
    }
} else {
    // If something went wrong, show a simple error
    echo "Could not delete this item. Please try again.";
}
exit;
?>