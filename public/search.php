<?php
/**
 * SEARCH PAGE
 * This page allows users to find specific entries by typing keywords.
 */

require_once '../config/db.php';
require_once '../includes/header.php';

// Check if the user is logged in
if (!$is_logged_in) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$transactions = [];
$search_performed = false;

// Default filter values
$query = $_GET['q'] ?? '';
$filter_type = $_GET['type'] ?? '';
$filter_category = $_GET['category'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

/**
 * ADVANCED SEARCH LOGIC
 * This part allows us to filter transactions by type, category, and date.
 * We build the SQL query piece by piece depending on what the user selected.
 */
if (isset($_GET['search']) || isset($_GET['q'])) {
    $search_performed = true;

    // Start with a basic query that gets EVERYTHING for this user
    $sql = "SELECT * FROM transactions WHERE user_id = ?";
    $params = [$user_id];

    // 1. If user typed a Keyword, add it to the query
    // We use ".=" to attach new rules to our SQL string
    if (!empty($query)) {
        $sql .= " AND (title LIKE ?)";
        $params[] = "%$query%"; // Put % around the word for partial matching
    }

    // 2. If user picked a Type (Income/Expense), add that rule
    if (!empty($filter_type)) {
        $sql .= " AND type = ?";
        $params[] = $filter_type;
    }

    // 3. If user picked a Category, add that rule
    if (!empty($filter_category)) {
        $sql .= " AND category = ?";
        $params[] = $filter_category;
    }

    // 4. Date Filters (From/To)
    if (!empty($date_from)) {
        $sql .= " AND date >= ?"; // Date must be after or on this day
        $params[] = $date_from;
    }
    if (!empty($date_to)) {
        $sql .= " AND date <= ?"; // Date must be before or on this day
        $params[] = $date_to;
    }

    // Finally, sort by newest first
    $sql .= " ORDER BY date DESC";

    // Connect to database and run this command
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();
}
?>

<div style="margin-bottom: 32px;">
    <h1 style="font-size: 32px; font-weight: 800; color: var(--text-dark);">Find Specific Items</h1>
    <p style="margin-top: 4px; color: var(--text-gray);">Looking for something from last month?</p>
</div>

<div class="card" style="margin-bottom: 32px;">
    <form action="search.php" method="GET">
        <input type="hidden" name="search" value="1">

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px;">
            <!-- Search Bar -->
            <div style="grid-column: 1 / -1; position: relative;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Keywords</label>
                <i class="ph ph-magnifying-glass"
                    style="position: absolute; left: 16px; top: 42px; color: var(--text-light-gray); font-size: 20px;"></i>
                <div style="position: relative;">
                    <input type="text" name="q" id="searchInput" autocomplete="off" placeholder="e.g. Rent, Freelance"
                        value="<?php echo htmlspecialchars($query); ?>"
                        style="width: 100%; padding-left: 48px; border-radius: var(--round-md); border: 1px solid var(--border-color);">
                    <div id="searchSuggestions"
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid var(--border-color); border-radius: 0 0 var(--round-md) var(--round-md); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); z-index: 50; display: none;">
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Type</label>
                <select name="type"
                    style="width: 100%; padding: 10px; border-radius: var(--round-md); border: 1px solid var(--border-color);">
                    <option value="">All Types</option>
                    <option value="income" <?php echo $filter_type == 'income' ? 'selected' : ''; ?>>Income</option>
                    <option value="expense" <?php echo $filter_type == 'expense' ? 'selected' : ''; ?>>Expense</option>
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Category</label>
                <select name="category"
                    style="width: 100%; padding: 10px; border-radius: var(--round-md); border: 1px solid var(--border-color);">
                    <option value="">All Categories</option>
                    <option value="Salary" <?php echo $filter_category == 'Salary' ? 'selected' : ''; ?>>Salary</option>
                    <option value="Food" <?php echo $filter_category == 'Food' ? 'selected' : ''; ?>>Food</option>
                    <option value="Transport" <?php echo $filter_category == 'Transport' ? 'selected' : ''; ?>>Transport
                    </option>
                    <option value="Utilities" <?php echo $filter_category == 'Utilities' ? 'selected' : ''; ?>>Utilities
                    </option>
                    <option value="Entertainment" <?php echo $filter_category == 'Entertainment' ? 'selected' : ''; ?>>
                        Entertainment</option>
                    <option value="Shopping" <?php echo $filter_category == 'Shopping' ? 'selected' : ''; ?>>Shopping
                    </option>
                    <option value="Healthcare" <?php echo $filter_category == 'Healthcare' ? 'selected' : ''; ?>>
                        Healthcare</option>
                    <option value="Other" <?php echo $filter_category == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">From Date</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>"
                    style="width: 100%; padding: 10px; border-radius: var(--round-md); border: 1px solid var(--border-color);">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">To Date</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>"
                    style="width: 100%; padding: 10px; border-radius: var(--round-md); border: 1px solid var(--border-color);">
            </div>
        </div>

        <div style="display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; border-radius: var(--round-md);">
                <i class="ph ph-magnifying-glass"></i> Search Records
            </button>
            <a href="search.php" class="btn btn-secondary" style="border-radius: var(--round-md);">Reset</a>
        </div>
    </form>
</div>

<!-- Search Results -->
<?php if ($search_performed): ?>
    <h3 style="margin-top: 0; font-weight: 700; color: var(--text-dark); margin-bottom: 24px;">
        Search Results <?php echo $query ? 'for "' . htmlspecialchars($query) . '"' : ''; ?>
    </h3>

    <?php if ($transactions): ?>
        <div class="card" style="padding: 0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 16px;">Date</th>
                        <th style="text-align: left; padding: 16px;">Description</th>
                        <th style="text-align: left; padding: 16px;">Category</th>
                        <th style="text-align: right; padding: 16px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr style="border-top: 1px solid var(--border-color);">
                            <td style="padding: 16px; color: var(--text-gray); font-size: 13px;">
                                <?php echo date('M d, Y', strtotime($t['date'])); ?>
                            </td>
                            <td style="padding: 16px; font-weight: 600; color: var(--text-dark);">
                                <?php echo htmlspecialchars($t['title']); ?>
                            </td>
                            <td style="padding: 16px;">
                                <span class="badge badge-<?php echo strtolower($t['category']); ?>">
                                    <?php echo htmlspecialchars($t['category']); ?>
                                </span>
                            </td>
                            <td
                                style="padding: 16px; text-align: right; font-weight: 700; color: <?php echo $t['type'] == 'income' ? 'var(--green)' : 'var(--red)'; ?>;">
                                <?php echo $t['type'] == 'income' ? '+' : '-'; ?>             <?php echo number_format($t['amount'], 2); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center; padding: 48px 24px;">
            <i class="ph ph-magnifying-glass" style="font-size: 48px; color: var(--text-light-gray); margin-bottom: 16px;"></i>
            <h3 style="margin-bottom: 8px; font-size: 18px; color: var(--text-dark);">No results found</h3>
            <p style="color: var(--text-gray);">Try adjusting your filters or search terms.</p>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>