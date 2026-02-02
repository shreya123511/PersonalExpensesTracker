<?php
/**
 * TRANSACTIONS PAGE
 * This page shows a complete list of everything the user has recorded.
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// If the user is not logged in, send them to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/**
 * TAB FILTER LOGIC
 * We check which tab the user clicked (All, Income, or Expense).
 */
$tab = $_GET['tab'] ?? 'all';

$sql = "SELECT * FROM transactions WHERE user_id = ?";
$params = [$user_id];

if ($tab === 'income') {
    $sql .= " AND type = 'income'";
} elseif ($tab === 'expense') {
    $sql .= " AND type = 'expense'";
}

$sql .= " ORDER BY date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">Transaction History</h1>
        <p style="color: var(--text-gray); margin-top: 4px;">Review everything coming in and going out.</p>
    </div>
    <a href="add.php" class="btn btn-primary">
        <i class="ph ph-plus"></i> Track New
    </a>
</div>

<!-- TABS FOR EASY SWITCHING -->
<div class="tabs">
    <a href="history.php?tab=all" class="tab-item <?php echo $tab === 'all' ? 'active' : ''; ?>">All Items</a>
    <a href="history.php?tab=income" class="tab-item <?php echo $tab === 'income' ? 'active' : ''; ?>">Income
        Only</a>
    <a href="history.php?tab=expense" class="tab-item <?php echo $tab === 'expense' ? 'active' : ''; ?>">Expenses
        Only</a>
</div>

<div class="card">
    <?php if ($transactions): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Details</th>
                    <th style="text-align: right;">Amount</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td>
                            <div style="font-size: 14px; font-weight: 600; color: var(--text-dark);">
                                <?php echo date('M d', strtotime($t['date'])); ?>
                            </div>
                            <div style="font-size: 11px; color: var(--text-light-gray);">
                                <?php echo date('Y', strtotime($t['date'])); ?>
                            </div>
                        </td>
                        <td style="font-weight: 600; color: var(--text-dark);">
                            <?php echo htmlspecialchars($t['title']); ?>
                            <div style="font-weight: 400; font-size: 12px; color: var(--text-light-gray);">
                                <?php echo htmlspecialchars($t['category']); ?>
                            </div>
                        </td>
                        <td style="text-align: right;" class="<?php echo $t['type'] == 'income' ? 'income' : 'expense'; ?>">
                            <div style="font-size: 14px; font-weight: 600; color: var(--text-dark);">
                                <?php echo $t['type'] == 'income' ? '+' : '-'; ?> NRs
                                <?php echo number_format($t['amount'], 2); ?>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <a href="edit.php?id=<?php echo $t['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <a href="delete.php?id=<?php echo $t['id']; ?>" onclick="return confirm('Delete this entry?')"
                                class="btn btn-secondary btn-sm"
                                style="color: var(--red); border-color: #fee2e2; margin-left: 8px;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: var(--text-gray);">Your list is currently empty.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>