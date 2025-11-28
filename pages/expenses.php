<?php
/**
 * Expenses Listing Page
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();

// Pagination settings
$per_page = 20;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

// Filter settings
$category_filter = sanitize_input($_GET['category'] ?? '');
$month_filter = sanitize_input($_GET['month'] ?? '');
$year_filter = sanitize_input($_GET['year'] ?? date('Y'));

// Build WHERE clause for filters
$where_conditions = ["e.user_id = ?"];
$params = [$user_id];

if (!empty($category_filter)) {
    $where_conditions[] = "e.category_id = ?";
    $params[] = $category_filter;
}

if (!empty($month_filter) && !empty($year_filter)) {
    $where_conditions[] = "YEAR(e.expense_date) = ? AND MONTH(e.expense_date) = ?";
    $params[] = $year_filter;
    $params[] = $month_filter;
} elseif (!empty($year_filter)) {
    $where_conditions[] = "YEAR(e.expense_date) = ?";
    $params[] = $year_filter;
}

$where_clause = implode(' AND ', $where_conditions);

try {
    // Get total count for pagination
    $total_count = $db->fetch(
        "SELECT COUNT(*) as count FROM expenses e WHERE $where_clause",
        $params
    )['count'];
    
    // Get expenses with pagination
    $expenses = $db->fetchAll(
        "SELECT e.*, c.name as category_name, c.color as category_color 
         FROM expenses e 
         JOIN categories c ON e.category_id = c.id 
         WHERE $where_clause 
         ORDER BY e.expense_date DESC, e.created_at DESC 
         LIMIT $per_page OFFSET $offset",
        $params
    );
    
    // Get categories for filter
    $categories = $db->fetchAll(
        "SELECT * FROM categories WHERE user_id = ? OR is_default = 1 ORDER BY name",
        [$user_id]
    );
    
    // Calculate pagination
    $total_pages = ceil($total_count / $per_page);
    
} catch (Exception $e) {
    log_error("Expenses listing error: " . $e->getMessage());
    $expenses = [];
    $categories = [];
    $total_count = 0;
    $total_pages = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-wallet2"></i> <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_message(); ?>
        
        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <h2><i class="bi bi-receipt"></i> My Expenses</h2>
                    <a href="add_expense.php" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add Expense
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($category_filter == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo escape_html($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="year" class="form-label">Year</label>
                        <select class="form-select" id="year" name="year">
                            <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo ($year_filter == $y) ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="month" class="form-label">Month</label>
                        <select class="form-select" id="month" name="month">
                            <option value="">All Months</option>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php echo ($month_filter == $m) ? 'selected' : ''; ?>>
                                    <?php echo get_month_name($m); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-outline-primary me-2">Filter</button>
                        <a href="expenses.php" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Expenses Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    Expenses (<?php echo $total_count; ?> total)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($expenses)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-receipt fs-1 text-muted"></i>
                        <h4 class="mt-3">No expenses found</h4>
                        <p class="text-muted">Start tracking your expenses by adding your first entry.</p>
                        <a href="add_expense.php" class="btn btn-primary">Add Expense</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expenses as $expense): ?>
                                    <tr>
                                        <td><?php echo format_date($expense['expense_date']); ?></td>
                                        <td>
                                            <div><?php echo escape_html($expense['description']); ?></div>
                                            <?php if (!empty($expense['notes'])): ?>
                                                <small class="text-muted"><?php echo escape_html($expense['notes']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge" style="background-color: <?php echo escape_html($expense['category_color']); ?>">
                                                <?php echo escape_html($expense['category_name']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold"><?php echo format_currency($expense['amount']); ?></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="edit_expense.php?id=<?php echo $expense['id']; ?>" 
                                                   class="btn btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete_expense.php?id=<?php echo $expense['id']; ?>" 
                                                   class="btn btn-outline-danger" title="Delete"
                                                   onclick="return confirm('Are you sure you want to delete this expense?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Expenses pagination" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&category=<?php echo $category_filter; ?>&month=<?php echo $month_filter; ?>&year=<?php echo $year_filter; ?>">Previous</a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&category=<?php echo $category_filter; ?>&month=<?php echo $month_filter; ?>&year=<?php echo $year_filter; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&category=<?php echo $category_filter; ?>&month=<?php echo $month_filter; ?>&year=<?php echo $year_filter; ?>">Next</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

