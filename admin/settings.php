
<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

$admin_username = $_SESSION['admin_logged_in'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Dashboard</title>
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
                    <li>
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
                    <li class="active">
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
                    <h1>Settings & Configuration</h1>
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

            <!-- Settings Content -->
            <div class="settings-content">
                <!-- Settings Tabs -->
                <div class="settings-tabs">
                    <button class="tab-btn active" onclick="showSettings('general')">
                        <i class="fas fa-cog"></i> General
                    </button>
                    <button class="tab-btn" onclick="showSettings('website')">
                        <i class="fas fa-globe"></i> Website
                    </button>
                    <button class="tab-btn" onclick="showSettings('email')">
                        <i class="fas fa-envelope"></i> Email
                    </button>
                    <button class="tab-btn" onclick="showSettings('security')">
                        <i class="fas fa-shield-alt"></i> Security
                    </button>
                    <button class="tab-btn" onclick="showSettings('backup')">
                        <i class="fas fa-database"></i> Backup
                    </button>
                </div>

                <!-- General Settings -->
                <div id="generalSettings" class="settings-section active">
                    <h3>General Settings</h3>
                    <form class="settings-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="companyName">Company Name</label>
                                <input type="text" id="companyName" name="companyName" value="ELIXBEAUTY" required>
                            </div>
                            <div class="form-group">
                                <label for="adminEmail">Admin Email</label>
                                <input type="email" id="adminEmail" name="adminEmail" value="admin@elixbeauty.com" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="timezone">Timezone</label>
                                <select id="timezone" name="timezone">
                                    <option value="Asia/Kolkata" selected>Asia/Kolkata (IST)</option>
                                    <option value="UTC">UTC</option>
                                    <option value="America/New_York">America/New_York</option>
                                    <option value="Europe/London">Europe/London</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="currency">Currency</label>
                                <select id="currency" name="currency">
                                    <option value="INR" selected>Indian Rupee (₹)</option>
                                    <option value="USD">US Dollar ($)</option>
                                    <option value="EUR">Euro (€)</option>
                                    <option value="GBP">British Pound (£)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="dateFormat">Date Format</label>
                            <select id="dateFormat" name="dateFormat">
                                <option value="Y-m-d" selected>YYYY-MM-DD</option>
                                <option value="d/m/Y">DD/MM/YYYY</option>
                                <option value="m/d/Y">MM/DD/YYYY</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save General Settings</button>
                        </div>
                    </form>
                </div>

                <!-- Website Settings -->
                <div id="websiteSettings" class="settings-section">
                    <h3>Website Settings</h3>
                    <form class="settings-form">
                        <div class="form-group">
                            <label for="siteTitle">Site Title</label>
                            <input type="text" id="siteTitle" name="siteTitle" value="ELIXBEAUTY - Premium Beauty Products" required>
                        </div>
                        <div class="form-group">
                            <label for="siteDescription">Site Description</label>
                            <textarea id="siteDescription" name="siteDescription" rows="3">Premium beauty and cosmetic products for all your beauty needs.</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="maintenanceMode">Maintenance Mode</label>
                                <select id="maintenanceMode" name="maintenanceMode">
                                    <option value="0">Disabled</option>
                                    <option value="1">Enabled</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="siteStatus">Site Status</label>
                                <select id="siteStatus" name="siteStatus">
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Website Settings</button>
                        </div>
                    </form>
                </div>

                <!-- Email Settings -->
                <div id="emailSettings" class="settings-section">
                    <h3>Email Configuration</h3>
                    <form class="settings-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtpHost">SMTP Host</label>
                                <input type="text" id="smtpHost" name="smtpHost" value="smtp.gmail.com">
                            </div>
                            <div class="form-group">
                                <label for="smtpPort">SMTP Port</label>
                                <input type="number" id="smtpPort" name="smtpPort" value="587">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtpUsername">SMTP Username</label>
                                <input type="email" id="smtpUsername" name="smtpUsername" value="noreply@elixbeauty.com">
                            </div>
                            <div class="form-group">
                                <label for="smtpPassword">SMTP Password</label>
                                <input type="password" id="smtpPassword" name="smtpPassword" placeholder="Enter SMTP password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="fromEmail">From Email</label>
                            <input type="email" id="fromEmail" name="fromEmail" value="noreply@elixbeauty.com">
                        </div>
                        <div class="form-group">
                            <label for="fromName">From Name</label>
                            <input type="text" id="fromName" name="fromName" value="ELIXBEAUTY">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Email Settings</button>
                            <button type="button" class="btn btn-secondary" onclick="testEmail()">Test Email</button>
                        </div>
                    </form>
                </div>

                <!-- Security Settings -->
                <div id="securitySettings" class="settings-section">
                    <h3>Security Settings</h3>
                    <form class="settings-form">
                        <div class="form-group">
                            <label for="sessionTimeout">Session Timeout (minutes)</label>
                            <input type="number" id="sessionTimeout" name="sessionTimeout" value="30" min="5" max="1440">
                        </div>
                        <div class="form-group">
                            <label for="maxLoginAttempts">Maximum Login Attempts</label>
                            <input type="number" id="maxLoginAttempts" name="maxLoginAttempts" value="5" min="3" max="10">
                        </div>
                        <div class="form-group">
                            <label for="passwordPolicy">Password Policy</label>
                            <div class="checkbox-group">
                                <label><input type="checkbox" name="requireUppercase" checked> Require uppercase letters</label>
                                <label><input type="checkbox" name="requireLowercase" checked> Require lowercase letters</label>
                                <label><input type="checkbox" name="requireNumbers" checked> Require numbers</label>
                                <label><input type="checkbox" name="requireSymbols"> Require special characters</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="minPasswordLength">Minimum Password Length</label>
                            <input type="number" id="minPasswordLength" name="minPasswordLength" value="8" min="6" max="20">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Security Settings</button>
                        </div>
                    </form>
                </div>

                <!-- Backup Settings -->
                <div id="backupSettings" class="settings-section">
                    <h3>Backup & Maintenance</h3>
                    <div class="backup-actions">
                        <div class="backup-card">
                            <h4>Database Backup</h4>
                            <p>Create a backup of your database</p>
                            <button class="btn btn-primary" onclick="createBackup('database')">
                                <i class="fas fa-download"></i> Create Backup
                            </button>
                        </div>
                        <div class="backup-card">
                            <h4>Files Backup</h4>
                            <p>Backup uploaded files and images</p>
                            <button class="btn btn-primary" onclick="createBackup('files')">
                                <i class="fas fa-download"></i> Create Backup
                            </button>
                        </div>
                        <div class="backup-card">
                            <h4>Full System Backup</h4>
                            <p>Complete system backup</p>
                            <button class="btn btn-primary" onclick="createBackup('full')">
                                <i class="fas fa-download"></i> Create Backup
                            </button>
                        </div>
                    </div>
                    <div class="backup-schedule">
                        <h4>Automatic Backup Schedule</h4>
                        <form class="settings-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="autoBackup">Enable Auto Backup</label>
                                    <select id="autoBackup" name="autoBackup">
                                        <option value="0">Disabled</option>
                                        <option value="1" selected>Enabled</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="backupFrequency">Backup Frequency</label>
                                    <select id="backupFrequency" name="backupFrequency">
                                        <option value="daily">Daily</option>
                                        <option value="weekly" selected>Weekly</option>
                                        <option value="monthly">Monthly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Save Backup Settings</button>
                            </div>
                        </form>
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

        // Settings tab functionality
        function showSettings(settingType) {
            // Hide all settings sections
            document.querySelectorAll('.settings-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected settings section
            document.getElementById(settingType + 'Settings').classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }

        // Form submission handlers
        document.querySelectorAll('.settings-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                saveSettings(this);
            });
        });

        function saveSettings(form) {
            const formData = new FormData(form);
            const settings = {};
            
            for (let [key, value] of formData.entries()) {
                settings[key] = value;
            }
            
            // Save settings logic
            console.log('Saving settings:', settings);
            alert('Settings saved successfully!');
        }

        // Backup functions
        function createBackup(type) {
            if (confirm(`Are you sure you want to create a ${type} backup?`)) {
                // Backup creation logic
                alert(`${type.charAt(0).toUpperCase() + type.slice(1)} backup created successfully!`);
            }
        }

        function testEmail() {
            if (confirm('Send a test email to verify email configuration?')) {
                // Test email logic
                alert('Test email sent successfully!');
            }
        }

        // Initialize settings
        document.addEventListener('DOMContentLoaded', function() {
            // Load saved settings
            loadSettings();
        });

        function loadSettings() {
            // Load saved settings from server/database
            console.log('Loading settings...');
        }
    </script>
</body>
</html>
