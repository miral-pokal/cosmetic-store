<?php
include 'config.php'; // path adjust karo if needed

$customers = [];

$query = "SELECT id, fullname, email, phone FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $customers[] = $row;
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers Management - Admin Dashboard</title>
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
                    <li class="active">
                        <a href="customers.php">
                            <i class="fas fa-users"></i>
                            Customers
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
                    <h1>Customers Management</h1>
                </div>
                
                <div class="header-right">
                    <div class="admin-user">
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

            <!-- Customers Content -->
            <div class="customers-content">
                <!-- Action Bar -->
                <div class="action-bar">
        </div>
    </div>
<!-- Customers Table -->
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
<?php if (!empty($customers)): ?>
    <?php foreach ($customers as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['fullname']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['phone']) ?></td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="4" style="text-align:center; padding: 20px;">No customers found</td>
    </tr>
<?php endif; ?>
</tbody>


                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Customer Modal -->
    <div id="customerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Customer</h2>
                <span class="close" onclick="closeCustomerModal()">&times;</span>
            </div>
            <form id="customerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="customerName">Full Name</label>
                        <input type="text" id="customerName" name="customerName" required>
                    </div>
                    <div class="form-group">
                        <label for="customerEmail">Email</label>
                        <input type="email" id="customerEmail" name="customerEmail" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="customerPhone">Phone</label>
                        <input type="tel" id="customerPhone" name="customerPhone" required>
                    </div>
            </form>
        </div>
    </div>

    <!-- Customer Details Modal -->
    <div id="customerDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Customer Details</h2>
                <span class="close" onclick="closeCustomerDetailsModal()">&times;</span>
            </div>
            <div id="customerDetails">
                <!-- Customer details will be populated here -->
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Filter functionality
        document.getElementById('statusFilter').addEventListener('change', function() {
            filterCustomers();
        });

        function filterCustomers() {
            const status = document.getElementById('statusFilter').value;
            // Implement filtering logic
            console.log('Filtering customers by status:', status);
        }

        // Customer functions
        function openAddCustomerModal() {
            document.getElementById('modalTitle').textContent = 'Add New Customer';
            document.getElementById('customerForm').reset();
            document.getElementById('customerModal').style.display = 'block';
        }

        function closeCustomerModal() {
            document.getElementById('customerModal').style.display = 'none';
        }

        function editCustomer(customerId) {
            document.getElementById('modalTitle').textContent = 'Edit Customer';
            // Populate form with customer data
            document.getElementById('customerModal').style.display = 'block';
        }

        function viewCustomer(customerId) {
            // Populate customer details
            document.getElementById('customerDetails').innerHTML = `
                <div class="customer-info">
                    <h3>Customer #${customerId}</h3>
                    <p><strong>Name:</strong> John Doe</p>
                    <p><strong>Email:</strong> john@email.com</p>
                    <p><strong>Phone:</strong> +91 98765 43210</p>
                    <p><strong>Status:</strong> <span class="status active">Active</span></p>
                    <p><strong>Total Orders:</strong> 5</p>
                    <p><strong>Total Spent:</strong> ₹3,450</p>
                    <p><strong>Address:</strong> 123 Main Street, City, State 12345</p>
                </div>
                <div class="customer-orders">
                    <h4>Recent Orders:</h4>
                    <ul>
                        <li>Order #ORD001 - ₹1,374 (Pending)</li>
                        <li>Order #ORD005 - ₹2,076 (Delivered)</li>
                    </ul>
                </div>
            `;
            document.getElementById('customerDetailsModal').style.display = 'block';
        }

        function deleteCustomer(customerId) {
            if (confirm('Are you sure you want to delete this customer?')) {
                // Delete customer logic
                alert('Customer deleted successfully!');
            }
        }

        function closeCustomerDetailsModal() {
            document.getElementById('customerDetailsModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const customerModal = document.getElementById('customerModal');
            const customerDetailsModal = document.getElementById('customerDetailsModal');
            if (event.target == customerModal) {
                customerModal.style.display = 'none';
            }
            if (event.target == customerDetailsModal) {
                customerDetailsModal.style.display = 'none';
            }
        }

        // Form submission
        document.getElementById('customerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Save customer logic
            alert('Customer saved successfully!');
            closeCustomerModal();
        });

        // Search functionality
        document.getElementById('searchCustomers').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            // Implement search logic
        });
    </script>
</body>
</html>
