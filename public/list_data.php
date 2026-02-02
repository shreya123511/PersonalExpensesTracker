<?php
require 'c:/xampp/htdocs/project_root/config/db.php';
$res = [];
$res['budgets'] = $pdo->query("SELECT * FROM budgets")->fetchAll(PDO::FETCH_ASSOC);
$res['transactions'] = $pdo->query("SELECT * FROM transactions WHERE type='expense' LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($res, JSON_PRETTY_PRINT);
?>