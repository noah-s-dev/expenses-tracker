<?php
/**
 * Reports and Expense Overview Page
 */

require_once '../config/database.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

// Require login
require_login();

$user_id = get_current_user_id();
$db = new Database();

// Get filter parameters
$year = intval($_GET['year'] ?? date('Y'));
$month = intval($_GET['month'] ?? date('n'));

// Get date range for selected month
$date_range = get_month_range($year, $month);

try {
    // Get monthly total
    $monthly_total = $db->fetch(
        "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ? AND expense_date BETWEEN ? AND ?",
        [$user_id, $date_range['start'], $date_range['end']]
    )['total'];
    
    // Get expense count
    $expense_count = $db->fetch(
        "SELECT COUNT(*) as count FROM expenses WHERE user_id = ? AND expense_date BETWEEN ? AND ?",
        [$user_id, $date_range['start'], $date_range['end']]
    )['count'];
    
    // Get daily expenses for the month
    $daily_expenses = $db->fetchAll(
        "SELECT expense_date, SUM(amount) as daily_total, COUNT(*) as daily_count
         FROM expenses 
         WHERE user_id = ? AND expense_date BETWEEN ? AND ?
         GROUP BY expense_date
         ORDER BY expense_date",
        [$user_id, $date_range['start'], $date_range['end']]
    );
    
    // Get top expenses for the month
    $top_expenses = $db->fetchAll(
        "SELECT e.*, c.name as category_name, c.color as category_color
         FROM expenses e
         JOIN categories c ON e.category_id = c.id
         WHERE e.user_id = ? AND e.expense_date BETWEEN ? AND ?
         ORDER BY e.amount DESC
         LIMIT 10",
        [$user_id, $date_range['start'], $date_range['end']]
    );
    
    // Get yearly comparison data
    $yearly_data = $db->fetchAll(
        "SELECT MONTH(expense_date) as month, SUM(amount) as monthly_total
         FROM expenses 
         WHERE user_id = ? AND YEAR(expense_date) = ?
         GROUP BY MONTH(expense_date)
         ORDER BY MONTH(expense_date)",
        [$user_id, $year]
    );
    
    // Calculate average daily expense
    $days_in_month = date('t', strtotime($date_range['start']));
    $average_daily = $monthly_total / $days_in_month;
    
} catch (Exception $e) {
    log_error("Reports page error: " . $e->getMessage());
    $monthly_total = 0;
    $expense_count = 0;
    $daily_expenses = [];
    $top_expenses = [];
    $yearly_data = [];
    $average_daily = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        <a class="nav-link" href="expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reports.php">Reports</a>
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
        
        <!-- Header and Filters -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h2><i class="bi bi-bar-chart"></i> Expense Reports</h2>
                <p class="text-muted">Detailed analysis of your spending patterns</p>
            </div>
            <div class="col-md-4">
                <form method="GET" action="" class="row g-2">
                    <div class="col-6">
                        <select class="form-select" name="year" onchange="this.form.submit()">
                            <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo ($year == $y) ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <select class="form-select" name="month" onchange="this.form.submit()">
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php echo ($month == $m) ? 'selected' : ''; ?>>
                                    <?php echo get_month_name($m); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Summary Cards -->
        <div class="row mb-4">
            <!-- Total Expenses -->
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h6 class="card-title">Total Expenses</h6>
                        <h3 class="mb-0"><?php echo format_currency($monthly_total); ?></h3>
                        <small>This month</small>
                    </div>
                </div>
            </div>
            
            <!-- Expense Count -->
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h6 class="card-title">Expenses</h6>
                        <h3 class="mb-0"><?php echo $expense_count; ?></h3>
                        <small>This month</small>
                    </div>
                </div>
            </div>
            
            <!-- Average Daily -->
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h6 class="card-title">Daily Average</h6>
                        <h3 class="mb-0"><?php echo format_currency($average_daily); ?></h3>
                        <small>Per day</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Category Breakdown Chart -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Category Breakdown</h5>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="bi bi-pie-chart fs-1 text-muted mb-3"></i>
                        <h6 class="text-muted">Coming Soon</h6>
                        <p class="small text-muted">Category breakdown charts will be available in the next update.</p>
                    </div>
                </div>
            </div>
            
            <!-- Monthly Trend -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Monthly Trend (<?php echo $year; ?>)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="trendChart" width="400" height="400"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Top Expenses -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Expenses</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($top_expenses)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach (array_slice($top_expenses, 0, 5) as $expense): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?php echo escape_html($expense['description']); ?></h6>
                                            <small class="text-muted">
                                                <span class="badge" style="background-color: <?php echo escape_html($expense['category_color']); ?>">
                                                    <?php echo escape_html($expense['category_name']); ?>
                                                </span>
                                                • <?php echo format_date($expense['expense_date']); ?>
                                            </small>
                                        </div>
                                        <span class="fw-bold"><?php echo format_currency($expense['amount']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-list-ol fs-1 text-muted"></i>
                                <h6 class="mt-3">No expenses this month</h6>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Daily Spending -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daily Spending Pattern</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($daily_expenses)): ?>
                            <canvas id="dailyChart" width="400" height="300"></canvas>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-calendar3 fs-1 text-muted"></i>
                                <h6 class="mt-3">No daily data</h6>
                                <p class="text-muted">Add expenses to see daily patterns.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js with fallback -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <script>
        // Monthly Trend Line Chart
        try {
            const trendCtx = document.getElementById('trendChart');
            if (trendCtx) {
                const monthlyData = new Array(12).fill(0);
                <?php foreach ($yearly_data as $data): ?>
                    monthlyData[<?php echo $data['month'] - 1; ?>] = <?php echo $data['monthly_total']; ?>;
                <?php endforeach; ?>
                
                const trendChart = new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Monthly Expenses',
                            data: monthlyData,
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return '$' + value.toFixed(2);
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return '$' + context.parsed.y.toFixed(2);
                                    }
                                }
                            }
                        }
                    }
                });
                
                if (trendChart) {
                    console.log('Trend chart created successfully');
                }
            }
        } catch (error) {
            console.error('Error creating trend chart:', error);
        }
        
        // Daily Spending Bar Chart
        <?php if (!empty($daily_expenses)): ?>
        try {
            const dailyCtx = document.getElementById('dailyChart');
            if (dailyCtx) {
                const dailyChart = new Chart(dailyCtx, {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode(array_map(function($d) { return date('j', strtotime($d['expense_date'])); }, $daily_expenses)); ?>,
                        datasets: [{
                            label: 'Daily Spending',
                            data: <?php echo json_encode(array_column($daily_expenses, 'daily_total')); ?>,
                            backgroundColor: 'rgba(40, 167, 69, 0.8)',
                            borderColor: '#28a745',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return '$' + value.toFixed(2);
                                    }
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Day of Month'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return '$' + context.parsed.y.toFixed(2);
                                    }
                                }
                            }
                        }
                    }
                });
                
                if (dailyChart) {
                    console.log('Daily chart created successfully');
                }
            }
        } catch (error) {
            console.error('Error creating daily chart:', error);
        }
        <?php endif; ?>
    </script>
    
    <!-- Copyright Footer -->
    <div class="text-center my-2">
        <div>
            <span>© 2025 . </span>
            <span class="text-muted">Developed by </span>
            <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
        </div>
    </div>
</body>
</html>

