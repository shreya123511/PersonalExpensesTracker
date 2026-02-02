<?php
/**
 * EDIT PAGE
 * This page allows users to change details of an item they already added.
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// If no ID is provided, go back to the dashboard
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/**
 * OWNERSHIP CHECK
 * We make sure this item belongs to the user who is logged in.
 */
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$t = $stmt->fetch();

// If the item isn't found, show an error message
if (!$t) {
    echo "<div class='main-content'><div class='card' style='color: var(--red);'>Item not found.</div></div>";
    require_once '../includes/footer.php';
    exit;
}

/**
 * Handle the form submission (when the user clicks "Update")
 */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $amount = floatval($_POST['amount']);
    $type = $_POST['type'];
    $category = $_POST['category'];
    $account = $_POST['account'];
    $account_type = $_POST['account_type'];
    $date = $_POST['date'];

    // Update the information in the database
    $update_sql = "UPDATE transactions SET title=?, amount=?, type=?, category=?, account=?, account_type=?, date=? WHERE id=? AND user_id=?";
    $update_stmt = $pdo->prepare($update_sql);

    if ($update_stmt->execute([$title, $amount, $type, $category, $account, $account_type, $date, $id, $user_id])) {
        // If it worked, go back to the dashboard
        header("Location: index.php");
        exit;
    }
}
?>

<div style="margin-bottom: 32px;">
    <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">Edit Item</h1>
    <p style="margin-top: 4px; color: var(--text-gray);">Change the details of your recorded item</p>
</div>

<div class="card" style="max-width: 600px;">
    <div
        style="padding: 24px; border-bottom: 1px solid var(--border-color); margin: -24px -24px 24px -24px; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 20px; font-weight: 700; margin: 0; color: var(--blue);">Item Details</h2>
        <a href="index.php" style="color: var(--text-gray); text-decoration: none; font-size: 20px;"><i
                class="ph ph-x"></i></a>
    </div>

    <form method="POST">
        <div
            style="display: flex; gap: 24px; margin-bottom: 24px; background: var(--gray-bg); padding: 16px; border-radius: var(--round-md);">
            <label
                style="font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px; color: var(--red);">
                <input type="radio" name="type" value="expense" <?php echo ($t['type'] == 'expense') ? 'checked' : ''; ?>
                    style="width: auto; accent-color: var(--red);"> <i class="ph ph-trend-down"></i> Expense
            </label>
            <label
                style="font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px; color: var(--green);">
                <input type="radio" name="type" value="income" <?php echo ($t['type'] == 'income') ? 'checked' : ''; ?>
                    style="width: auto; accent-color: var(--green);"> <i class="ph ph-trend-up"></i> Income
            </label>
        </div>

        <div class="form-group">
            <label>Description</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($t['title']); ?>" required
                placeholder="e.g. Coffee">
        </div>

        <div class="form-group">
            <label>Amount (NRs)</label>
            <input type="number" step="0.01" name="amount" value="<?php echo htmlspecialchars($t['amount']); ?>"
                required>
        </div>

        <div class="form-group">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div>
                    <label>Category</label>
                    <select name="category" style="border-radius: var(--round-md);">
                        <optgroup label="Income">
                            <?php
                            $inc_cats = ['Salary', 'Business', 'Bonus', 'Gift', 'Interest'];
                            foreach ($inc_cats as $cat) {
                                $sel = ($t['category'] == $cat) ? 'selected' : '';
                                echo "<option value='$cat' $sel>$cat</option>";
                            }
                            ?>
                        </optgroup>
                        <optgroup label="Expenses">
                            <?php
                            $exp_cats = ['Food', 'Transport', 'Utilities', 'Entertainment', 'Shopping', 'Healthcare', 'Other'];
                            foreach ($exp_cats as $cat) {
                                $sel = ($t['category'] == $cat) ? 'selected' : '';
                                echo "<option value='$cat' $sel>$cat</option>";
                            }
                            ?>
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label>Money Source</label>
                    <select name="account" style="border-radius: var(--round-md);">
                        <?php
                        $sources = ['Main Bank', 'Cash', 'Mobile Wallet', 'Savings', 'Other'];
                        foreach ($sources as $source) {
                            $sel = ($t['account'] == $source) ? 'selected' : '';
                            echo "<option value='$source' $sel>$source</option>";
                        }
                        ?>
                    </select>
                    <input type="hidden" name="account_type" value="General">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" value="<?php echo $t['date']; ?>" required>
        </div>

        <div style="margin-top: 40px;">
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-weight: 700;">Update
                Item</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>