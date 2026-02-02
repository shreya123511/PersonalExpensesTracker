<?php
/**
 * MY DREAMS PAGE
 * This page helps users save for specific things (like a new car or vacation).
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// Check if the user is logged in
if (!$is_logged_in) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = '';

/**
 * Handle NEW GOAL creation
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_goal'])) {
    $name = $_POST['name'] ?? '';
    $target = $_POST['target'] ?? 0;
    $deadline = $_POST['deadline'] ?? null;

    if ($name && $target > 0) {
        // Save the new goal to the database
        $stmt = $pdo->prepare("INSERT INTO savings_goals (user_id, name, target_amount, deadline) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $target, $deadline]);
        $success_msg = "Goal '$name' was added.";
    }
}

/**
 * Handle CONTRIBUTIONS (adding money to a goal)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contribute'])) {
    $goal_id = $_POST['goal_id'];
    $amount = $_POST['amount'];

    if ($amount > 0) {
        // STEP 1: Find out the name of the goal (so we can save it in the transaction list)
        $stmt = $pdo->prepare("SELECT name FROM savings_goals WHERE id = ? AND user_id = ?");
        $stmt->execute([$goal_id, $user_id]);
        $goal = $stmt->fetch();
        $goal_name = $goal['name'] ?? 'Savings Goal';

        // STEP 2: Add money to the goal in the 'savings_goals' table
        $stmt = $pdo->prepare("UPDATE savings_goals SET current_amount = current_amount + ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$amount, $goal_id, $user_id]);

        // STEP 3: Remove money from your main balance by adding an 'expense'
        // This makes sure your total balance goes down when you move money to savings
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, title, amount, type, category, account, account_type, date) VALUES (?, ?, ?, 'expense', 'Savings', 'Main Bank', 'General', NOW())");
        $stmt->execute([$user_id, "Saved for: " . $goal_name, $amount]);

        $success_msg = "Money added to your goal and deducted from balance.";
    }
}

/**
 * FETCH ALL GOALS
 * Get the list of all goals for the logged-in user.
 */
$stmt = $pdo->prepare("SELECT * FROM savings_goals WHERE user_id = ? ORDER BY deadline ASC");
$stmt->execute([$user_id]);
$goals = $stmt->fetchAll();
?>

<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">My Dreams</h1>
        <p style="color: var(--text-gray); margin-top: 4px;">Set a goal and we'll help you reach it.</p>
    </div>
</div>

<?php if ($success_msg): ?>
    <div
        style="background: var(--success-bg); border-radius: var(--radius-md); border-left: 4px solid var(--success); padding: 16px; margin-bottom: 32px; display: flex; align-items: center; gap: 12px;">
        <i class="ph ph-check-circle" style="color: var(--success); font-size: 20px;"></i>
        <span style="color: var(--success); font-weight: 600; font-size: 14px;">
            <?php echo $success_msg; ?>
        </span>
    </div>
<?php endif; ?>

<div class="dashboard-grid">
    <!-- Goal Form -->
    <div class="card">
        <h3 class="card-title">New Goal</h3>
        <form method="POST">
            <input type="hidden" name="add_goal" value="1">
            <div class="form-group">
                <label>Goal Name</label>
                <input type="text" name="name" required placeholder="e.g. Dream House, Tesla Model S">
            </div>
            <div class="form-group">
                <label>Target Amount (NRs)</label>
                <input type="number" name="target" step="0.01" required placeholder="5000000">
            </div>
            <div class="form-group">
                <label>Target Date (Optional)</label>
                <input type="date" name="deadline">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Add Goal</button>
        </form>
    </div>

    <!-- Active Goals -->
    <div>
        <?php foreach ($goals as $goal):
            $progress = ($goal['target_amount'] > 0) ? ($goal['current_amount'] / $goal['target_amount']) * 100 : 0;
            $color = $progress >= 100 ? 'var(--green)' : 'var(--blue)';
            ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div>
                        <div style="font-weight: 700; color: var(--text-primary); font-size: 18px;">
                            <?php echo htmlspecialchars($goal['name']); ?>
                        </div>
                        <div
                            style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                            <?php echo $goal['deadline'] ? 'Deadline: ' . date('M d, Y', strtotime($goal['deadline'])) : 'No Deadline'; ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 800; color: var(--text-primary);">NRs
                            <?php echo number_format($goal['current_amount']); ?>
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">of
                            <?php echo number_format($goal['target_amount']); ?>
                        </div>
                    </div>
                </div>

                <div
                    style="height: 12px; background: var(--bg-body); border-radius: 99px; overflow: hidden; margin-bottom: 20px;">
                    <div
                        style="width: <?php echo min($progress, 100); ?>%; height: 100%; background: <?php echo $color; ?>; transition: width 1s ease;">
                    </div>
                </div>

                <form method="POST" style="display: flex; gap: 8px;">
                    <input type="hidden" name="contribute" value="1">
                    <input type="hidden" name="goal_id" value="<?php echo $goal['id']; ?>">
                    <input type="number" name="amount" required placeholder="Amt" style="padding: 8px; flex: 1;">
                    <button type="submit" class="btn btn-secondary btn-sm" style="padding: 8px 16px;">Contribute</button>
                </form>
            </div>
        <?php endforeach; ?>

        <?php if (empty($goals)): ?>
            <div class="card" style="text-align: center; color: var(--text-secondary); padding: 60px 24px;">
                <i class="ph ph-flag-banner" style="font-size: 64px; opacity: 0.1; margin-bottom: 24px;"></i>
                <h3 style="color: var(--text-primary);">No Goals Found</h3>
                <p>Define your financial milestones to stay motivated.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>