<?php
require 'c:/xampp/htdocs/project_root/config/db.php';
header('Content-Type: application/json');
$stmt = $pdo->query("SELECT * FROM budgets");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_PRETTY_PRINT);
?>