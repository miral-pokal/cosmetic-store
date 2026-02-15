<?php
session_start();
// db_connect.php includes PDO connection
require_once __DIR__ . '/../db_connect.php'; 

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Fetch products for table
try { 
    // Fetching data for the table
    $stmt = $pdo->query("SELECT product_id, product_name, product_price, product_image, category, stock_quantity, description, created_at FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management - Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css?v=1.1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
.alert-message {
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
    font-weight: bold;
    animation: fadeOut 0.5s ease-in forwards;
    animation-delay: 3s; 
}

.alert-success {
    background-color: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.alert-error {
    background-color: #ffebee;
    color: #d32f2f;
    border: 1px solid #ffcdd2;
}

@keyframes fadeOut {
    99% { 
        opacity: 1; 
        height: auto;
        padding: 10px;
        margin-bottom: 10px;
    }
    100% {
        opacity: 0;
        height: 0;
        padding: 0;
        margin: 0;
        display: none; 
    }
}

.modal {
    display: none; 
    position: fixed; 
    z-index: 1001; 
    left: 0;
    top: 0;
    width: 100%;
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.4); 
}
.modal-content {
    background-color: #fefefe;
    margin: 10% auto; 
    padding: 20px;
    border: 1px solid #888;
    width: 80%; 
    max-width: 600px;
    border-radius: 8px;
}
</style>

</head>
<body>
    <div class="admin-wrapper">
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
                    <li class="active">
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
                    
                </ul>
            </nav>
        </div>

        <div class="admin-main">
            <header class="admin-header">
                <div class="header-left">
                    <button id="sidebar-toggle" class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Products Management</h1>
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

            <div class="products-content">
                <div class="action-bar">
                    <button class="btn btn-primary" onclick="openAddProductModal()">
                        <i class="fas fa-plus"></i> Add New Product
                    </button>
                    <div class="search-box">
                        <input type="text" placeholder="Search products..." id="searchProducts">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <?php if (!empty($_GET['success']) || !empty($_GET['error'])): ?>
                    <?php 
                        $message = '';
                        $class = 'alert-success';

                        if (!empty($_GET['success'])) {
                            if ($_GET['success'] == 'save') {
                                $message = 'Product saved successfully (added or updated).';
                            } elseif ($_GET['success'] == 'delete') {
                                $message = 'Product deleted successfully.';
                                $class = 'alert-error'; 
                            } 
                        } elseif (!empty($_GET['error'])) {
                            $class = 'alert-error';
                            if ($_GET['error'] == 'db') {
                                $message = 'Database error while saving product.';
                            } elseif ($_GET['error'] == 'invalid') {
                                $message = 'Invalid product data provided.';
                            } elseif ($_GET['error'] == 'db_error') {
                                $message = 'Error deleting product from the database.';
                            } elseif ($_GET['error'] == 'Invalid+ID') {
                                $message = 'Error: Invalid Product ID provided.';
                            } else {
                                $message = 'An unknown error occurred.';
                            }
                        } 
                    ?>
                    <?php if ($message): ?>
                        <div class="alert-message <?php echo $class; ?>"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="productsTableBody">
<?php if (empty($products)): ?>
                            <tr>
                                <td colspan="7">No products found. Click "Add New Product" to create one.</td>
                            </tr>
<?php else: ?>
<?php foreach ($products as $p): ?>
                            <tr data-product='<?php echo htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8'); ?>'>
                                <td><img src="<?php echo htmlspecialchars('../' . ($p['product_image'] ?? 'img/default.png')); ?>" alt="Product" class="product-thumb"></td>
                                <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($p['category'])); ?></td>
                                <td>₹<?php echo number_format((float)$p['product_price'], 2); ?></td>
                                <td><?php echo (int)$p['stock_quantity']; ?></td>
                                <td><span class="status active"><?php echo (int)$p['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-edit" onclick="editProduct(this)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <button class="btn btn-sm btn-delete" onclick="deleteProduct('<?php echo htmlspecialchars($p['product_id']); ?>')">
                                    <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
<?php endforeach; ?>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Product</h2>
                <span class="close" onclick="closeProductModal()">&times;</span>
            </div>
            <form id="productForm" action="save_product.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="product_id" id="modalProductId">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" id="productName" name="productName" required>
                    </div>
                    <div class="form-group">
                        <label for="productCategory">Category</label>
                        <select id="productCategory" name="productCategory" required>
                            <option value="">Select Category</option>
                            <option value="face">Face</option>
                            <option value="hair">Hair</option>
                            <option value="natural">Natural</option>
                            <option value="makeup">Makeup</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="productPrice">Price (₹)</label>
                        <input type="number" id="productPrice" name="productPrice" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="productStock">Stock Quantity</label>
                        <input type="number" id="productStock" name="productStock" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="productImage">Product Image (Leave blank to keep existing)</label>
                    <input type="file" id="productImage" name="productImage" accept="image/*">
                    <p id="currentImageDisplay" style="margin-top: 5px; font-size: 0.9em; color: #555;"></p>
                </div>
                <div class="form-group">
                    <label for="productDescription">Description</label>
                    <textarea id="productDescription" name="productDescription" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeProductModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sidebar toggle
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('collapsed');
        });

        // Product modal functions
        function openAddProductModal() {
            document.getElementById('modalTitle').textContent = 'Add New Product';
            document.getElementById('productForm').reset();
            document.getElementById('modalProductId').value = ''; 
            document.getElementById('currentImageDisplay').textContent = '';
            document.getElementById('productImage').required = true; 

            document.getElementById('productModal').style.display = 'block';
        }

        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        function editProduct(buttonElement) {
            const row = buttonElement.closest('tr');
            // Decode the data safely
            const p = JSON.parse(row.getAttribute('data-product'));
            
            document.getElementById('modalTitle').textContent = 'Edit Product: ' + p.product_name;
            
            // Populate form fields
            document.getElementById('modalProductId').value = p.product_id; 
            document.getElementById('productName').value = p.product_name;
            document.getElementById('productCategory').value = p.category; // <- અહીં ભૂલ સુધારાઈ
            document.getElementById('productPrice').value = parseFloat(p.product_price).toFixed(2);
            document.getElementById('productStock').value = parseInt(p.stock_quantity);
            document.getElementById('productDescription').value = p.description || '';
            document.getElementById('productImage').required = false;
            
            if (p.product_image) {
                document.getElementById('currentImageDisplay').textContent = 'Current Image: ' + p.product_image.split('/').pop();
            } else {
                document.getElementById('currentImageDisplay').textContent = 'No current image.';
            }

            document.getElementById('productModal').style.display = 'block';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // Delete function uses product_id
        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product with ID: ' + productId + '?')) {
                window.location.href = "delete_product.php?product_id=" + encodeURIComponent(productId);
            }
        }

        // Search functionality 
        document.getElementById('searchProducts').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const tableBody = document.getElementById('productsTableBody');
            const rows = tableBody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                if (row.querySelector('.alert-message')) continue; 
                
                const productName = row.cells[1].textContent.toLowerCase();
                const productCategory = row.cells[2].textContent.toLowerCase();

                if (productName.includes(searchTerm) || productCategory.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>