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
    <title>Inventory Management - Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css?v=1.1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                    <li class="active">
                        <a href="inventory.php">
                            <i class="fas fa-warehouse"></i>
                            Inventory
                        </a>
                    </li>
                    <li>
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
                    <h1>Inventory Management</h1>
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

            <!-- Inventory Content -->
            <div class="inventory-content">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Products</h3>
                            <p class="stat-number">156</p>
                            <span class="stat-change positive">+12 this month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Low Stock</h3>
                            <p class="stat-number">8</p>
                            <span class="stat-change negative">Needs attention</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Out of Stock</h3>
                            <p class="stat-number">3</p>
                            <span class="stat-change negative">Restock needed</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Inventory Value</h3>
                            <p class="stat-number">₹45,230</p>
                            <span class="stat-change positive">+8% from last month</span>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="action-bar">
                    <button class="btn btn-primary" onclick="openStockUpdateModal()">
                        <i class="fas fa-plus"></i> Update Stock
                    </button>
                    <button class="btn btn-secondary" onclick="exportInventory()">
                        <i class="fas fa-download"></i> Export Inventory
                    </button>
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
                    <div class="search-box">
                        <input type="text" placeholder="Search inventory..." id="searchInventory">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <!-- Inventory Table -->
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Current Stock</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            <!-- Sample Inventory -->
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="../img/face1.png" alt="Product" class="product-thumb">
                                        <div>
                                            <strong>Natural Foundation</strong>
                                            <small>SKU: NAT001</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Face</td>
                                <td>45</td>
                                <td>20</td>
                                <td><span class="status active">In Stock</span></td>
                                <td>2024-08-24</td>
                                <td>
                                    <button class="btn btn-sm btn-edit" onclick="updateStock('NAT001')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-view" onclick="viewStockHistory('NAT001')">
                                        <i class="fas fa-history"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="../img/shampoo1.png" alt="Product" class="product-thumb">
                                        <div>
                                            <strong>Hair Care Combo</strong>
                                            <small>SKU: COM001</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Hair</td>
                                <td>23</td>
                                <td>25</td>
                                <td><span class="status warning">Low Stock</span></td>
                                <td>2024-08-23</td>
                                <td>
                                    <button class="btn btn-sm btn-edit" onclick="updateStock('COM001')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-view" onclick="viewStockHistory('COM001')">
                                        <i class="fas fa-history"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="../img/serum1.png" alt="Product" class="product-thumb">
                                        <div>
                                            <strong>Hair Serum</strong>
                                            <small>SKU: SRM001</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Hair</td>
                                <td>0</td>
                                <td>15</td>
                                <td><span class="status danger">Out of Stock</span></td>
                                <td>2024-08-22</td>
                                <td>
                                    <button class="btn btn-sm btn-edit" onclick="updateStock('SRM001')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-view" onclick="viewStockHistory('SRM001')">
                                        <i class="fas fa-history"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Update Modal -->
    <div id="stockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Update Stock</h2>
                <span class="close" onclick="closeStockModal()">&times;</span>
            </div>
            <form id="stockForm">
                <div class="form-group">
                    <label for="productSelect">Product:</label>
                    <select id="productSelect" name="productSelect" required>
                        <option value="">Select Product</option>
                        <option value="NAT001">Natural Foundation</option>
                        <option value="COM001">Hair Care Combo</option>
                        <option value="SRM001">Hair Serum</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="currentStock">Current Stock:</label>
                        <input type="number" id="currentStock" name="currentStock" readonly>
                    </div>
                    <div class="form-group">
                        <label for="newStock">New Stock:</label>
                        <input type="number" id="newStock" name="newStock" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="stockReason">Reason for Update:</label>
                    <select id="stockReason" name="stockReason" required>
                        <option value="">Select Reason</option>
                        <option value="restock">Restock</option>
                        <option value="sale">Sale</option>
                        <option value="damage">Damage</option>
                        <option value="adjustment">Stock Adjustment</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stockNotes">Notes:</label>
                    <textarea id="stockNotes" name="stockNotes" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeStockModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Stock</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stock History Modal -->
    <div id="historyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Stock History</h2>
                <span class="close" onclick="closeHistoryModal()">&times;</span>
            </div>
            <div id="stockHistory">
                <!-- Stock history will be populated here -->
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Filter functionality
        document.getElementById('categoryFilter').addEventListener('change', function() {
            filterInventory();
        });

        function filterInventory() {
            const category = document.getElementById('categoryFilter').value;
            // Implement filtering logic
            console.log('Filtering inventory by category:', category);
        }

        // Stock functions
        function openStockUpdateModal() {
            document.getElementById('stockModal').style.display = 'block';
        }

        function closeStockModal() {
            document.getElementById('stockModal').style.display = 'none';
        }

        function updateStock(productId) {
            // Populate form with current stock
            document.getElementById('productSelect').value = productId;
            // Set current stock based on product
            if (productId === 'NAT001') {
                document.getElementById('currentStock').value = '45';
            } else if (productId === 'COM001') {
                document.getElementById('currentStock').value = '23';
            } else if (productId === 'SRM001') {
                document.getElementById('currentStock').value = '0';
            }
            document.getElementById('stockModal').style.display = 'block';
        }

        function viewStockHistory(productId) {
            // Populate stock history
            document.getElementById('stockHistory').innerHTML = `
                <div class="history-info">
                    <h3>Stock History for ${productId}</h3>
                    <div class="history-timeline">
                        <div class="history-item">
                            <span class="history-date">2024-08-24</span>
                            <span class="history-action">Stock Updated</span>
                            <span class="history-details">From 40 to 45 (+5)</span>
                            <span class="history-reason">Restock</span>
                        </div>
                        <div class="history-item">
                            <span class="history-date">2024-08-20</span>
                            <span class="history-action">Sale</span>
                            <span class="history-details">From 45 to 40 (-5)</span>
                            <span class="history-reason">Customer Order</span>
                        </div>
                        <div class="history-item">
                            <span class="history-date">2024-08-15</span>
                            <span class="history-action">Stock Updated</span>
                            <span class="history-details">From 35 to 45 (+10)</span>
                            <span class="history-reason">Restock</span>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('historyModal').style.display = 'block';
        }

        function closeHistoryModal() {
            document.getElementById('historyModal').style.display = 'none';
        }

        function exportInventory() {
            // Export inventory to CSV/Excel
            alert('Inventory exported successfully!');
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const stockModal = document.getElementById('stockModal');
            const historyModal = document.getElementById('historyModal');
            if (event.target == stockModal) {
                stockModal.style.display = 'none';
            }
            if (event.target == historyModal) {
                historyModal.style.display = 'none';
            }
        }

        // Form submission
        document.getElementById('stockForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const productId = document.getElementById('productSelect').value;
            const newStock = document.getElementById('newStock').value;
            const reason = document.getElementById('stockReason').value;
            
            // Update stock logic
            alert(`Stock updated successfully for ${productId} to ${newStock}`);
            closeStockModal();
        });

        // Search functionality
        document.getElementById('searchInventory').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            // Implement search logic
        });
    </script>
</body>
</html>
