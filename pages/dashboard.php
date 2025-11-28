<?php
/**
 * Dashboard Page
 * Main page after user login
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();

// Get current month data
$current_month = get_current_month_range();

try {
    // Get user info
    $user = $db->fetch("SELECT first_name, last_name FROM users WHERE id = ?", [$user_id]);
    
    // Get current month expenses
    $monthly_total = $db->fetch(
        "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ? AND expense_date BETWEEN ? AND ?",
        [$user_id, $current_month['start'], $current_month['end']]
    )['total'];
    
    // Get expense count for current month
    $expense_count = $db->fetch(
        "SELECT COUNT(*) as count FROM expenses WHERE user_id = ? AND expense_date BETWEEN ? AND ?",
        [$user_id, $current_month['start'], $current_month['end']]
    )['count'];
    
    // Get recent expenses
    $recent_expenses = $db->fetchAll(
        "SELECT e.*, c.name as category_name, c.color as category_color 
         FROM expenses e 
         JOIN categories c ON e.category_id = c.id 
         WHERE e.user_id = ? 
         ORDER BY e.expense_date DESC, e.created_at DESC 
         LIMIT 5",
        [$user_id]
    );
    
} catch (Exception $e) {
    log_error("Dashboard error: " . $e->getMessage());
    $user = ['first_name' => 'User', 'last_name' => ''];
    $monthly_total = 0;
    $expense_count = 0;
    $recent_expenses = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo escape_html($user['first_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_message(); ?>
        
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col">
                <h1>Welcome back, <?php echo escape_html($user['first_name']); ?>!</h1>
                <p class="text-muted">Here's your expense overview for <?php echo date('F Y'); ?></p>
            </div>
        </div>
        
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">This Month</h6>
                                <h3 class="mb-0"><?php echo format_currency($monthly_total); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-currency-dollar fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Expense Count</h6>
                                <h3 class="mb-0"><?php echo $expense_count; ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-list-ul fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Recent Expenses -->
            <div class="col-md-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Expenses</h5>
                        <a href="add_expense.php" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus"></i> Add Expense
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_expenses)): ?>
                            <p class="text-muted text-center py-4">
                                No expenses recorded yet. <a href="add_expense.php">Add your first expense</a>
                            </p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th>Category</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_expenses as $expense): ?>
                                            <tr>
                                                <td><?php echo format_date($expense['expense_date']); ?></td>
                                                <td><?php echo escape_html($expense['description']); ?></td>
                                                <td>
                                                    <span class="badge" style="background-color: <?php echo escape_html($expense['category_color']); ?>">
                                                        <?php echo escape_html($expense['category_name']); ?>
                                                    </span>
                                                </td>
                                                <td class="text-end"><?php echo format_currency($expense['amount']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center">
                                <a href="expenses.php" class="btn btn-outline-primary">View All Expenses</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Category Breakdown -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Category Breakdown</h5>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="bi bi-pie-chart fs-1 text-muted mb-3"></i>
                        <h6 class="text-muted">Coming Soon</h6>
                        <p class="small text-muted">Category breakdown feature will be available in the next update.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Copyright Footer -->
    <div class="text-center my-2">
        <div>
            <span>© 2025 . </span>
            <span class="text-muted">Developed by </span>
            <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

