<?php
/**
 * ADD NEW ENTRY PAGE
 * This page allows users to record their income (money coming in) 
 * or expenses (money going out).
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// If the user is not logged in, send them to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';

/**
 * Handle the form submission (when the user clicks "Add Entry")
 */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the data from the form
    $title = trim($_POST['title']);     // The name of the expense/income
    $amount = floatval($_POST['amount']); // The money value (converted to a number)
    $type = $_POST['type'];             // "income" or "expense"
    $category = $_POST['category'];     // e.g., "Food", "Transport"
    $account = $_POST['account'];       // e.g., "Cash", "Bank"
    $account_type = $_POST['account_type']; // e.g., "Cash", "Bank", "Wallet"
    $date = $_POST['date'];             // The date it happened
    $user_id = $_SESSION['user_id'];    // The ID of the currently logged-in user

    // Basic check to make sure the user filled in everything correctly
    if (empty($title) || $amount <= 0 || empty($date)) {
        $error = "Please fill in all details correctly.";
    } else {
        // Save the data to the database
        // We use "?" placeholders to keep the database safe from hackers
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, title, amount, type, category, account, account_type, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt->execute([$user_id, $title, $amount, $type, $category, $account, $account_type, $date])) {
            // BUDGET CHECK: If this was an expense, check if the user exceeded their limit
            if ($type === 'expense') {
                $month = date('Y-m', strtotime($date));

                // 1. Get the limit for this category
                $stmt = $pdo->prepare("SELECT amount FROM budgets WHERE user_id = ? AND category = ? AND month = ?");
                $stmt->execute([$user_id, $category, $month]);
                $budget = $stmt->fetch();

                if ($budget) {
                    // 2. Get total spent this month for this category
                    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions 
                                           WHERE user_id = ? AND type = 'expense' AND category = ? 
                                           AND DATE_FORMAT(date, '%Y-%m') = ?");
                    $stmt->execute([$user_id, $category, $month]);
                    $total_spent = $stmt->fetch()['total'] ?? 0;

                    if ($total_spent > $budget['amount']) {
                        $_SESSION['budget_alert'] = "Warning: You have exceeded your $category budget! (NRs " . number_format($total_spent) . " spent of " . number_format($budget['amount']) . " limit)";
                    }
                }
            }

            // If it worked, go back to the dashboard
            header("Location: index.php");
            exit;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<?php
$pre_type = $_GET['type'] ?? 'expense';
?>

<div style="margin-bottom: 32px;">
    <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">New Transaction</h1>
    <p style="margin-top: 4px; color: var(--text-gray);">Keep track of where your money is going.</p>
</div>

<!-- Form Container -->
<div class="card" style="max-width: 600px;">
    <div
        style="padding: 24px; border-bottom: 1px solid var(--border-color); margin: -24px -24px 24px -24px; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 20px; font-weight: 700; margin: 0; color: var(--blue);">Item Details</h2>
        <a href="index.php" style="color: var(--text-gray); text-decoration: none; font-size: 20px;"><i
                class="ph ph-x"></i></a>
    </div>

    <?php if ($error): ?>
        <div
            style="margin-bottom: 24px; border-radius: var(--round-md); background: var(--light-red); color: var(--red); padding: 12px; font-size: 14px; border-left: 3px solid var(--red);">
            <i class="ph ph-warning-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div
            style="display: flex; gap: 24px; margin-bottom: 24px; background: var(--gray-bg); padding: 16px; border-radius: var(--round-md);">
            <label
                style="font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px; color: var(--red);">
                <input type="radio" name="type" value="expense" <?php echo ($pre_type == 'expense') ? 'checked' : ''; ?>
                    style="width: auto; accent-color: var(--red);"> <i class="ph ph-trend-down"></i> Expense
            </label>
            <label
                style="font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px; color: var(--green);">
                <input type="radio" name="type" value="income" <?php echo ($pre_type == 'income') ? 'checked' : ''; ?>
                    style="width: auto; accent-color: var(--green);"> <i class="ph ph-trend-up"></i> Income
            </label>
        </div>

        <div class="form-group">
            <label>What is this for?</label>
            <div style="position: relative;">
                <i class="ph ph-pencil-simple"
                    style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                <input type="text" name="title" required placeholder="e.g. October Salary or Coffee at Starbucks"
                    style="padding-left: 48px;">
            </div>
        </div>

        <div class="form-group">
            <label>Amount (NRs)</label>
            <div style="position: relative;">
                <i class="ph ph-currency-circle-dollar"
                    style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                <input type="number" step="0.01" name="amount" required placeholder="0.00" style="padding-left: 48px;">
            </div>
        </div>

        <div class="form-group">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div>
                    <label>Category</label>
                    <select name="category" style="border-radius: var(--round-md);">
                        <option value="" disabled selected>-- Select --</option>
                        <optgroup label="Income">
                            <option value="Salary">Salary / Paycheck</option>
                            <option value="Business">Business / Freelance</option>
                            <option value="Bonus">Bonus / Extra</option>
                            <option value="Gift">Gift / Pocket Money</option>
                            <option value="Interest">Interest / Profit</option>
                        </optgroup>
                        <optgroup label="Expenses">
                            <option value="Food">Food & Dining</option>
                            <option value="Transport">Transportation</option>
                            <option value="Utilities">Utilities & Bills</option>
                            <option value="Entertainment">Entertainment</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Healthcare">Medical & Health</option>
                            <option value="Other">Other Miscellaneous</option>
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label>Money Source</label>
                    <select name="account" style="border-radius: var(--round-md);">
                        <option value="Main Bank">Main Bank Account</option>
                        <option value="Cash">Cash in Hand</option>
                        <option value="Mobile Wallet">Mobile Wallet (e.g. eSewa)</option>
                        <option value="Savings">Savings Account</option>
                        <option value="Other">Other Source</option>
                    </select>
                    <!-- We keep account_type hidden or simplified to match the choice -->
                    <input type="hidden" name="account_type" value="General">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Date</label>
            <div style="position: relative;">
                <i class="ph ph-calendar"
                    style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required
                    style="padding-left: 48px;">
            </div>
        </div>

        <div style="margin-top: 40px;">
            <button type="submit" class="btn btn-primary"
                style="width: 100%; padding: 16px; font-size: 16px; border-radius: var(--radius-md); font-weight: 700;">Save
                It</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>