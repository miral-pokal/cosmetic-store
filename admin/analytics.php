<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css?v=1.1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <img src="../img/logo.png" alt="ELIXBEAUTY" class="sidebar-logo">
                <h3>Admin Panel</h3>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="products.php">
                            <i class="fas fa-box"></i>
                            Products
                        </a>
                    </li>
                    <li>
                        <a href="orders.php">
                            <i class="fas fa-shopping-cart"></i>
                            Orders
                        </a>
                    </li>
                    <li>
                        <a href="customers.php">
                            <i class="fas fa-users"></i>
                            Customers
                        </a>
                    </li>
                    <li>
                        <a href="inventory.php">
                            <i class="fas fa-warehouse"></i>
                            Inventory
                        </a>
                    </li>
                    <li class="active">
                        <a href="analytics.php">
                            <i class="fas fa-chart-line"></i>
                            Analytics
                        </a>
                    </li>
                    <li>
                        <a href="settings.php">
                            <i class="fas fa-cog"></i>
                            Settings
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Top Header -->
            <header class="admin-header">
                <div class="header-left">
                    <button id="sidebar-toggle" class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Analytics & Reports</h1>
                </div>
                
                <div class="header-right">
                    <div class="admin-user">
                        <span>Welcome, <?php echo htmlspecialchars($admin_username); ?></span>
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <i class="fas fa-user-circle"></i>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Analytics Content -->
            <div class="analytics-content">
                <!-- Filter Bar -->
                <div class="filter-bar">
                    <div class="filter-group">
                        <label>Date Range:</label>
                        <select id="dateRange">
                            <option value="7">Last 7 Days</option>
                            <option value="30" selected>Last 30 Days</option>
                            <option value="90">Last 3 Months</option>
                            <option value="365">Last Year</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Category:</label>
                        <select id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="face">Face</option>
                            <option value="hair">Hair</option>
                            <option value="natural">Natural</option>
                            <option value="makeup">Makeup</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" onclick="generateReport()">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                </div>

                <!-- Stats Overview -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Orders</h3>
                            <p class="stat-number">1,247</p>
                            <span class="stat-change positive">+15% from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Revenue</h3>
                            <p class="stat-number">₹2,45,680</p>
                            <span class="stat-change positive">+22% from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>New Customers</h3>
                            <p class="stat-number">89</p>
                            <span class="stat-change positive">+8% from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Products Sold</h3>
                            <p class="stat-number">3,456</p>
                            <span class="stat-change positive">+18% from last month</span>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="charts-section">
                    <div class="chart-row">
                        <!-- Sales Chart -->
                        <div class="chart-container">
                            <div class="chart-header">
                                <h3>Sales Trend</h3>
                                <div class="chart-actions">
                                    <button class="btn btn-sm" onclick="toggleChart('sales')">Toggle</button>
                                </div>
                            </div>
                            <canvas id="salesChart" width="400" height="200"></canvas>
                        </div>

                        <!-- Category Performance -->
                        <div class="chart-container">
                            <div class="chart-header">
                                <h3>Category Performance</h3>
                                <div class="chart-actions">
                                    <button class="btn btn-sm" onclick="toggleChart('category')">Toggle</button>
                                </div>
                            </div>
                            <canvas id="categoryChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <div class="chart-row">
                        <!-- Top Products -->
                        <div class="chart-container">
                            <div class="chart-header">
                                <h3>Top Selling Products</h3>
                            </div>
                            <div class="top-products">
                                <div class="product-item">
                                    <span class="rank">1</span>
                                    <img src="../img/face1.png" alt="Product" class="product-thumb">
                                    <div class="product-info">
                                        <strong>Natural Foundation</strong>
                                        <small>156 units sold</small>
                                    </div>
                                    <span class="sales-amount">₹27,300</span>
                                </div>
                                <div class="product-item">
                                    <span class="rank">2</span>
                                    <img src="../img/shampoo1.png" alt="Product" class="product-thumb">
                                    <div class="product-info">
                                        <strong>Hair Care Combo</strong>
                                        <small>134 units sold</small>
                                    </div>
                                    <span class="sales-amount">₹1,60,666</span>
                                </div>
                                <div class="product-item">
                                    <span class="rank">3</span>
                                    <img src="../img/serum1.png" alt="Product" class="product-thumb">
                                    <div class="product-info">
                                        <strong>Hair Serum</strong>
                                        <small>98 units sold</small>
                                    </div>
                                    <span class="sales-amount">₹1,17,600</span>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Demographics -->
                        <div class="chart-container">
                            <div class="chart-header">
                                <h3>Customer Demographics</h3>
                            </div>
                            <canvas id="demographicsChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Detailed Reports -->
                <div class="reports-section">
                    <h3>Detailed Reports</h3>
                    <div class="report-tabs">
                        <button class="tab-btn active" onclick="showReport('sales')">Sales Report</button>
                        <button class="tab-btn" onclick="showReport('inventory')">Inventory Report</button>
                        <button class="tab-btn" onclick="showReport('customers')">Customer Report</button>
                    </div>
                    
                    <div id="salesReport" class="report-content active">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Orders</th>
                                    <th>Revenue</th>
                                    <th>Products Sold</th>
                                    <th>New Customers</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2024-08-24</td>
                                    <td>45</td>
                                    <td>₹8,950</td>
                                    <td>67</td>
                                    <td>12</td>
                                </tr>
                                <tr>
                                    <td>2024-08-23</td>
                                    <td>38</td>
                                    <td>₹7,200</td>
                                    <td>54</td>
                                    <td>8</td>
                                </tr>
                                <tr>
                                    <td>2024-08-22</td>
                                    <td>42</td>
                                    <td>₹9,100</td>
                                    <td>61</td>
                                    <td>15</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Initialize charts when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
        });

        function initializeCharts() {
            // Sales Trend Chart
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        label: 'Sales (₹)',
                        data: [45000, 52000, 48000, 61000],
                        borderColor: '#4CAF50',
                        backgroundColor: 'rgba(76, 175, 80, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });

            // Category Performance Chart
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            new Chart(categoryCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Face', 'Hair', 'Natural', 'Makeup'],
                    datasets: [{
                        data: [35, 40, 15, 10],
                        backgroundColor: [
                            '#FF6384',
                            '#36A2EB',
                            '#FFCE56',
                            '#4BC0C0'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });

            // Customer Demographics Chart
            const demographicsCtx = document.getElementById('demographicsChart').getContext('2d');
            new Chart(demographicsCtx, {
                type: 'bar',
                data: {
                    labels: ['18-25', '26-35', '36-45', '46+'],
                    datasets: [{
                        label: 'Customers',
                        data: [45, 78, 34, 23],
                        backgroundColor: '#9C27B0'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        }

        // Filter functionality
        document.getElementById('dateRange').addEventListener('change', function() {
            updateAnalytics();
        });

        document.getElementById('categoryFilter').addEventListener('change', function() {
            updateAnalytics();
        });

        function updateAnalytics() {
            const dateRange = document.getElementById('dateRange').value;
            const category = document.getElementById('categoryFilter').value;
            
            // Update charts and data based on filters
            console.log('Updating analytics:', { dateRange, category });
        }

        function generateReport() {
            // Generate and download report
            alert('Report generated successfully!');
        }

        function toggleChart(chartType) {
            // Toggle chart visibility
            console.log('Toggling chart:', chartType);
        }

        function showReport(reportType) {
            // Hide all reports
            document.querySelectorAll('.report-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected report
            document.getElementById(reportType + 'Report').classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
