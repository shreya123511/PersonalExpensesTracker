<?php
/**
 * MAIN DASHBOARD
 * This is the first page a user sees when they log in.
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// Only show content if the user is logged in
if ($is_logged_in):
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    /**
     * SEARCH & FILTER LOGIC
     * This section decides which items to show based on what the user types in the search bar.
     */
    $search = $_GET['search'] ?? '';
    $cat_filter = $_GET['category'] ?? '';

    $where_clauses = ["user_id = ?"];
    $params = [$user_id];

    if ($search) {
        // Look for the search text in the title or category
        $where_clauses[] = "(title LIKE ? OR category LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if ($cat_filter) {
        // Show only items from a specific category
        $where_clauses[] = "category = ?";
        $params[] = $cat_filter;
    }

    $where_sql = implode(" AND ", $where_clauses);

    /**
     * FETCHING MONEY TOTALS
     * We ask the database to calculate the total income and total expenses for this user.
     */

    // 1. Get Total Income
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'income'");
    $stmt->execute([$user_id]);
    $income = $stmt->fetch()['total'] ?? 0;

    // 2. Get Total Expenses
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense'");
    $stmt->execute([$user_id]);
    $expense = $stmt->fetch()['total'] ?? 0;

    // 3. Get Recent Items (Limited to 10 latest)
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE $where_sql ORDER BY date DESC LIMIT 10");
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();

    /**
     * CHART DATA
     * Collecting data for the circles and bars you see on the dashboard.
     */

    // Data for the "Where money goes" chart
    $stmt = $pdo->prepare("SELECT category, SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense' GROUP BY category");
    $stmt->execute([$user_id]);
    $chart_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $labels = array_column($chart_raw, 'category');
    $data = array_column($chart_raw, 'total');

    // Data for the 6-month trend chart
    $months = [];
    $income_data = [];
    $expense_data = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $months[] = date('M', strtotime("-$i months"));

        // Get income for this specific month
        $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'income' AND DATE_FORMAT(date, '%Y-%m') = ?");
        $stmt->execute([$user_id, $month]);
        $income_data[] = $stmt->fetch()['total'] ?? 0;

        // Get expenses for this specific month
        $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense' AND DATE_FORMAT(date, '%Y-%m') = ?");
        $stmt->execute([$user_id, $month]);
        $expense_data[] = $stmt->fetch()['total'] ?? 0;
    }

    // Calculate how much is left over
    $savings = $income - $expense;

    /**
     * SAVINGS SCORE
     * A simple score from 0 to 10. 
     * Formula: (Savings / Income) * 10
     */
    $savings_score = 0;
    if ($income > 0 && $savings > 0) {
        $savings_score = round(($savings / $income) * 10, 1);
    } elseif ($savings > 0) {
        $savings_score = 10; // No income but saved money? Perfect!
    }

    /**
     * DYNAMIC MONEY TIPS
     * We give different advice based on how much the user is saving.
     */
    $tip_text = "Start adding entries to see your money tips here.";
    if ($income > 0) {
        $rate = ($savings / $income) * 100;

        if ($rate >= 50) {
            $tip_text = "Amazing! You are saving half of what you earn. You are a super saver!";
        } elseif ($rate >= 20) {
            $tip_text = "Great job! Saving " . round($rate) . "% of your income is a very healthy habit.";
        } elseif ($rate > 0) {
            $tip_text = "You're saving " . round($rate) . "%. Try to cut down on 'Other' costs to reach 20%!";
        } else {
            $tip_text = "Your spending is currently higher than your income. Try to limit non-essential shopping.";
        }
    }

    // Show a message if spending is higher than income
    $warning = '';
    if ($expense > $income && $income > 0) {
        $warning = "Your spending is higher than your income. Try to save more next month.";
    }
    ?>
    <!-- Simple Dashboard Header -->
    <div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">Hi,
                <?php echo htmlspecialchars($username); ?>!
            </h1>
            <p style="color: var(--text-gray); margin-top: 4px;">Here's what your money looks like today.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="search.php" class="btn btn-secondary" style="border-radius: 99px;">
                <i class="ph ph-magnifying-glass"></i> Find Item
            </a>
            <a href="add.php" class="btn btn-primary" style="border-radius: 99px; padding: 10px 24px;">
                <i class="ph ph-plus"></i> Track New
            </a>
        </div>
    </div>

    <!-- Alert System -->
    <?php if (isset($_SESSION['budget_alert'])): ?>
        <div
            style="background: var(--light-red); border-radius: var(--round-md); border-left: 4px solid var(--red); padding: 16px; margin-bottom: 32px; display: flex; align-items: center; gap: 12px; animation: slideIn 0.3s ease;">
            <i class="ph ph-warning-circle" style="color: var(--red); font-size: 20px;"></i>
            <span style="color: var(--red); font-weight: 700; font-size: 14px;"><?php echo $_SESSION['budget_alert']; ?></span>
            <?php unset($_SESSION['budget_alert']); ?>
        </div>
    <?php endif; ?>

    <!-- Money Overview Boxes -->
    <div class="dashboard-stats">
        <div class="stat-box" style="border-left: 4px solid var(--blue);">
            <div class="stat-label">Available Balance</div>
            <div class="stat-value">NRs <?php echo number_format($savings, 2); ?></div>
        </div>
        <div class="stat-box" style="border-left: 4px solid var(--green);">
            <div class="stat-label">Money In</div>
            <div class="stat-value" style="color: var(--green);">+ <?php echo number_format($income, 2); ?></div>
        </div>
        <div class="stat-box" style="border-left: 4px solid var(--red);">
            <div class="stat-label">Money Out</div>
            <div class="stat-value" style="color: var(--red);">- <?php echo number_format($expense, 2); ?></div>
        </div>
        <div class="stat-box" style="border-left: 4px solid #8B5CF6;">
            <div class="stat-label">Health Score</div>
            <div class="stat-value" style="color: #8B5CF6;"><?php echo $savings_score; ?>/10</div>
        </div>
    </div>

    <!-- Savings Goals & Money Tip -->
    <div class="dashboard-grid" style="margin-bottom: 32px;">
        <!-- Card showing progress for your savings goals -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 class="card-title" style="margin: 0;">My Dreams & Goals</h3>
                <a href="dreams.php" class="btn btn-secondary btn-sm" style="border-radius: 99px;">New Goal</a>
            </div>

            <?php
            // Fetch up to 3 savings goals from the database
            $stmt = $pdo->prepare("SELECT * FROM savings_goals WHERE user_id = ? LIMIT 3");
            $stmt->execute([$user_id]);
            $goals = $stmt->fetchAll();
            ?>

            <?php if ($goals): ?>
                <?php foreach ($goals as $goal):
                    // Calculate percentage of goal reached
                    $progress = ($goal['target_amount'] > 0) ? ($goal['current_amount'] / $goal['target_amount']) * 100 : 0;
                    ?>
                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span
                                style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($goal['name']); ?></span>
                            <span style="font-size: 13px; font-weight: 700; color: var(--blue);">
                                NRs <?php echo number_format($goal['current_amount']); ?> /
                                <?php echo number_format($goal['target_amount']); ?>
                            </span>
                        </div>
                        <!-- Progress Bar (The line that fills up as you save) -->
                        <div style="height: 10px; background: var(--gray-bg); border-radius: 99px; overflow: hidden;">
                            <div
                                style="width: <?php echo min($progress, 100); ?>%; height: 100%; background: linear-gradient(90deg, var(--blue), #8B5CF6); transition: width 1s ease;">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 32px; background: var(--gray-bg); border-radius: var(--round-md);">
                    <p style="color: var(--text-gray); font-size: 14px;">No active goals yet. Start saving for something
                        big!</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Card providing a simple money tip based on your spending -->
        <div class="card" style="background: linear-gradient(135deg, var(--blue) 0%, var(--dark-blue) 100%); color: white;">
            <h3 class="card-title" style="color: white; margin-bottom: 12px;">Quick Tip for You</h3>
            <p style="font-size: 15px; opacity: 0.9; margin-bottom: 24px;"><?php echo $tip_text; ?></p>
            <div style="display: flex; gap: 12px;">
                <a href="add.php?type=income" class="btn"
                    style="flex: 1; background: white; color: var(--blue); padding: 12px; border: none;">Got Paid?</a>
                <a href="add.php?type=expense" class="btn"
                    style="flex: 1; background: rgba(255,255,255,0.2); color: white; padding: 12px; border: 1px solid rgba(255,255,255,0.3);">Spent
                    Money?</a>
            </div>
        </div>
    </div>

    <!-- Data Layout -->
    <div class="dashboard-grid">
        <!-- Transaction Ledger -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 class="card-title" style="margin: 0;">Latest Activities</h3>
                <form action="index.php" method="GET" style="display: flex; gap: 8px;">
                    <input type="text" name="search" placeholder="Search..."
                        value="<?php echo htmlspecialchars($search); ?>" style="padding: 6px 12px; width: 180px;">
                    <button type="submit" class="btn btn-secondary btn-sm" style="padding: 6px 12px;">Filter</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Spending Info</th>
                        <th style="text-align: right;">Amount</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t):
                        $cat_class = 'badge-' . strtolower($t['category']);
                        ?>
                        <tr>
                            <td>
                                <div
                                    style="font-weight: 500; font-size: 12px; color: var(--text-light-gray); margin-bottom: 4px;">
                                    <?php echo date('M d, Y', strtotime($t['date'])); ?>
                                </div>
                                <span class="badge <?php echo $cat_class; ?>">
                                    <?php echo htmlspecialchars($t['category']); ?>
                                </span>
                            </td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($t['title']); ?></td>
                            <td style="text-align: right;" class="<?php echo $t['type'] == 'income' ? 'income' : 'expense'; ?>">
                                <?php echo $t['type'] == 'income' ? '+' : '-'; ?>         <?php echo number_format($t['amount'], 2); ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 12px; justify-content: flex-end; align-items: center;">
                                    <a href="edit.php?id=<?php echo $t['id']; ?>" style="color: var(--text-light-gray);"><i
                                            class="ph ph-pencil-simple"></i></a>
                                    <a href="delete.php?id=<?php echo $t['id']; ?>"
                                        onclick="return confirm('Delete this item?')"
                                        style="color: var(--red); opacity: 0.6;"><i class="ph ph-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Analytics Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div class="card">
                <h3 class="card-title">Where money goes</h3>
                <div style="height: 220px;">
                    <canvas id="miniChart"></canvas>
                </div>
            </div>
            <div class="card">
                <h3 class="card-title">Monthly Trend</h3>
                <div style="height: 220px;">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- CHART INITIALIZATION -->
    <script>     /**      * These variables hold the data we fetched from PHP earlier.      * The charts use this data to draw the circles and bars.      */     const chartLabels = <?php echo json_encode($labels); ?>;     const chartData = <?php echo json_encode($data); ?>;     const barLabels = <?php echo json_encode($months); ?>;     const incomeValues = <?php echo json_encode($income_data); ?>;     const expenseValues = <?php echo json_encode($expense_data); ?>;
         // Colors for our charts     const chartPalette = ['#2563EB', '#F59E0B', '#F97316', '#8B5CF6', '#06B6D4', '#EC4899'];
    </script>

<?php else: ?>
    <!-- Simple Landing Page for new users -->
    <div style="min-height: 100vh; background: white; color: var(--text-dark);">
        <!-- Navigation Bar -->
        <div
            style="max-width: 1200px; margin: 0 auto; padding: 24px 40px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="ph ph-hand-coins" style="font-size: 32px; color: var(--blue);"></i>
                <span style="font-size: 24px; font-weight: 800; letter-spacing: -0.02em;">MeroKhata</span>
            </div>
            <div style="display: flex; gap: 16px; align-items: center;">
                <a href="login.php"
                    style="text-decoration: none; color: var(--text-gray); font-weight: 600; font-size: 15px;">Login</a>
                <a href="signup.php" class="btn btn-primary" style="padding: 10px 24px; border-radius: 99px;">Get
                    Started</a>
            </div>
        </div>

        <!-- Main Hero Section (Large text at the top) -->
        <div style="max-width: 800px; margin: 80px auto; text-align: center; padding: 0 40px;">
            <h1 style="font-size: 64px; font-weight: 800; letter-spacing: -0.04em; line-height: 1.1; margin-bottom: 24px;">
                Save money. <br><span style="color: var(--blue);">Live better.</span>
            </h1>
            <p style="font-size: 20px; color: var(--text-gray); line-height: 1.6; margin-bottom: 40px;">
                The easiest way to track your daily spending and reach your savings goals. No complex tools, just simple
                tracking for your money.
            </p>
            <div style="display: flex; justify-content: center; gap: 16px;">
                <a href="signup.php" class="btn btn-primary"
                    style="padding: 14px 32px; font-size: 16px; border-radius: 99px;">Join MeroKhata</a>
                <a href="login.php" class="btn btn-secondary"
                    style="padding: 14px 32px; font-size: 16px; border-radius: 99px;">Open Tracker</a>
            </div>
        </div>

        <!-- Feature Boxes Section -->
        <div style="max-width: 1100px; margin: 0 auto 100px; padding: 0 40px;">
            <div
                style="background: var(--gray-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px;">
                    <div style="text-align: center;">
                        <div
                            style="width: 48px; height: 48px; background: var(--light-blue); color: var(--blue); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                            <i class="ph ph-shield-check" style="font-size: 24px;"></i>
                        </div>
                        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">100% Private</h3>
                        <p style="font-size: 14px; color: var(--text-gray); line-height: 1.5;">Your money data
                            stays yours. Always secure.</p>
                    </div>
                    <div style="text-align: center;">
                        <div
                            style="width: 48px; height: 48px; background: #FFF7ED; color: #EA580C; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                            <i class="ph ph-lightning" style="font-size: 24px;"></i>
                        </div>
                        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Quick Setup</h3>
                        <p style="font-size: 14px; color: var(--text-gray); line-height: 1.5;">Start tracking in less
                            than 30 seconds.</p>
                    </div>
                    <div style="text-align: center;">
                        <div
                            style="width: 48px; height: 48px; background: #F0FDF4; color: #16A34A; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                            <i class="ph ph-target" style="font-size: 24px;"></i>
                        </div>
                        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Build Savings</h3>
                        <p style="font-size: 14px; color: var(--text-gray); line-height: 1.5;">Set targets and watch
                            your money grow.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
// Include the footer to close the HTML tags and add standard scripts
require_once '../includes/footer.php';
?>