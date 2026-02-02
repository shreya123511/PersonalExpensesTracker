<?php
// Suggestions for search box autocomplete

require_once '../config/db.php';

header('Content-Type: application/json');

session_start();

// Login check
if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    // Search items
    $sql = "SELECT DISTINCT title, category FROM transactions 
            WHERE user_id = ? AND (title LIKE ? OR category LIKE ?) 
            ORDER BY date DESC LIMIT 5";

    $stmt = $pdo->prepare($sql);
    $searchTerm = "%$query%";
    $stmt->execute([$user_id, $searchTerm, $searchTerm]);

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Results format
    $suggestions = [];
    foreach ($results as $row) {
        $suggestions[] = [
            'label' => $row['title'] . ' (' . $row['category'] . ')', // What the user sees
            'value' => $row['title']                                  // What gets filled in the box
        ];
    }

    // Convert array to JSON so JavaScript can understand it
    echo json_encode($suggestions);

} catch (PDOException $e) {
    // If something breaks, just return an empty list
    echo json_encode([]);
}
