<?php
/**
 * MONEY LIMITS (BUDGETS) PAGE
 * This page helps users set a limit on how much they want to spend 
 * on different things each month.
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// Check if the user is logged in
if (!$is_logged_in) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$current_month = date('Y-m');
$success_msg = '';

/**
 * Handle Budget Creation or Update
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);

    // DEBUG: Ensure values are correct
    if ($category !== '' && $amount > 0) {
        try {
            // This query either inserts a new budget or updates the old one if it exists
            $stmt = $pdo->prepare("INSERT INTO budgets (user_id, category, amount, month) 
                                   VALUES (?, ?, ?, ?) 
                                   ON DUPLICATE KEY UPDATE amount = ?");
            $success = $stmt->execute([$user_id, $category, $amount, $current_month, $amount]);

            if ($success) {
                $success_msg = "Your budget for $category was saved for $current_month.";
            } else {
                $_SESSION['budget_alert'] = "Database Error: Could not save budget.";
            }
        } catch (PDOException $e) {
            $_SESSION['budget_alert'] = "Database Error: " . $e->getMessage();
        }
    }
}

/**
 * FETCH BUDGETS & SPENDING
 */

// 1. Get the budgets for this month
$stmt = $pdo->prepare("SELECT * FROM budgets WHERE user_id = ? AND month = ?");
$stmt->execute([$user_id, $current_month]);
$budgets = $stmt->fetchAll();

// 2. Get the actual spending for each category this month
$stmt = $pdo->prepare("SELECT category, SUM(amount) as spent FROM transactions 
                       WHERE user_id = ? AND type = 'expense' AND DATE_FORMAT(date, '%Y-%m') = ? 
                       GROUP BY category");
$stmt->execute([$user_id, $current_month]);
$spending_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">Money Limits</h1>
        <p style="color: var(--text-gray); margin-top: 4px;">Set how much you want to spend this month</p>
    </div>
</div>

<?php if (isset($_SESSION['budget_alert'])): ?>
    <div
        style="background: var(--light-red); border-radius: var(--round-md); border-left: 4px solid var(--red); padding: 16px; margin-bottom: 32px; display: flex; align-items: center; gap: 12px;">
        <i class="ph ph-warning-circle" style="color: var(--red); font-size: 20px;"></i>
        <span style="color: var(--red); font-weight: 700; font-size: 14px;"><?php echo $_SESSION['budget_alert']; ?></span>
        <?php unset($_SESSION['budget_alert']); ?>
    </div>
<?php endif; ?>

<?php if ($success_msg): ?>
    <div
        style="background: var(--light-green); border-radius: var(--round-md); border-left: 4px solid var(--green); padding: 16px; margin-bottom: 32px; display: flex; align-items: center; gap: 12px;">
        <i class="ph ph-check-circle" style="color: var(--green); font-size: 20px;"></i>
        <span style="color: var(--green); font-weight: 600; font-size: 14px;"><?php echo $success_msg; ?></span>
    </div>
<?php endif; ?>

<div class="dashboard-grid">
    <!-- Form to set a budget -->
    <div class="card">
        <h3 class="card-title">Set New Limit</h3>
        <form method="POST">
            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="Food">Food & Dining</option>
                    <option value="Transport">Transportation</option>
                    <option value="Utilities">Utilities & Bills</option>
                    <option value="Entertainment">Entertainment</option>
                    <option value="Healthcare">Medical & Health</option>
                    <option value="Shopping">Shopping</option>
                    <option value="Other">Other Miscellaneous</option>
                </select>
            </div>
            <div class="form-group">
                <label>Limit Amount (NRs)</label>
                <input type="number" name="amount" step="0.01" required placeholder="e.g. 15000">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Budget</button>
        </form>
    </div>

    <!-- Progress of current budgets -->
    <div>
        <?php foreach ($budgets as $b):
            $spent = $spending_raw[$b['category']] ?? 0;
            $percent = $b['amount'] > 0 ? ($spent / $b['amount']) * 100 : 0;
            $status_color = $percent > 100 ? 'var(--red)' : ($percent > 80 ? 'var(--orange)' : 'var(--green)');
            $bg_color = $percent > 100 ? 'var(--light-red)' : ($percent > 80 ? 'var(--light-orange)' : 'var(--light-green)');
            ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div>
                        <div style="font-weight: 700; color: var(--text-dark); font-size: 16px;">
                            <?php echo htmlspecialchars($b['category']); ?>
                        </div>
                        <div style="font-size: 12px; color: var(--text-gray); text-transform: uppercase; margin-top: 2px;">
                            Monthly Budget
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 800; color: var(--text-dark); font-size: 18px;">
                            NRs <?php echo number_format($spent); ?>
                        </div>
                        <div style="font-size: 12px; color: var(--text-gray);">
                            spent of <?php echo number_format($b['amount']); ?>
                        </div>
                    </div>
                </div>

                <div
                    style="height: 10px; background: var(--gray-bg); border-radius: 99px; overflow: hidden; margin-bottom: 12px;">
                    <div
                        style="width: <?php echo min($percent, 100); ?>%; height: 100%; background: <?php echo $status_color; ?>; transition: width 1s ease;">
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span class="badge" style="background: <?php echo $bg_color; ?>; color: <?php echo $status_color; ?>;">
                        <?php echo round($percent); ?>% Used
                    </span>
                    <?php if ($percent > 100): ?>
                        <span style="font-size: 12px; color: var(--red); font-weight: 700;">Over Limit</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($budgets)): ?>
            <div class="card" style="text-align: center; color: var(--text-gray); padding: 80px 24px;">
                <i class="ph ph-target" style="font-size: 64px; opacity: 0.1; margin-bottom: 24px;"></i>
                <h3 style="color: var(--text-dark); margin-bottom: 8px;">No Budgets Found</h3>
                <p>Setting simple budgets is the best way to save money.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>