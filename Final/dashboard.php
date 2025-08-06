<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AssetPro - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="main-header">
        <div class="logo">AssetPro</div>
        <nav>
            <a href="home.php">Home</a>
            <a href="dashboard.php" class="active">Assets</a>
            <a href="dashboard_analytics.php">Dashboard</a>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </header>
    <main class="dashboard-main">
        <section class="asset-controls">
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="🔍 Search assets...">
            </div>
            <select id="statusFilter">
                <option value="">All Status</option>
                <option value="ACTIVE">Active</option>
                <option value="MAINTENANCE">Maintenance</option>
                <option value="INACTIVE">Inactive</option>
            </select>
            <button class="add-asset-btn" id="addAssetBtn">+ Add Asset</button>
            <button class="report-btn" id="generateReportBtn">Generate Report</button>
            <button class="backup-btn" id="backupBtn">Backup Assets</button>
        </section>
        <section class="asset-list-section">
            <div class="asset-list-header">
                <span id="assetCount">Showing 0 assets</span>
                <div class="view-toggle">
                    <button id="gridViewBtn" class="active">Grid</button>
                    <button id="listViewBtn">List</button>
                </div>
            </div>
            <div id="assetGrid" class="asset-grid"></div>
            <div id="assetList" class="asset-list" style="display:none;"></div>
        </section>
    </main>

    <!-- Add/Edit Asset Modal -->
    <div id="assetModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2 id="modalTitle">Add Asset</h2>
            <form id="assetForm">
                <input type="hidden" id="assetId" name="id">
                <label>Asset Code</label>
                <input type="text" id="assetCode" name="code" required>
                <label>Name</label>
                <input type="text" id="assetName" name="name" required>
                <label>Type</label>
                <select id="assetType" name="type" required>
                    <option value="Hardware">Hardware</option>
                    <option value="Software">Software</option>
                </select>
                <label>Status</label>
                <select id="assetStatus" name="status" required>
                    <option value="ACTIVE">Active</option>
                    <option value="MAINTENANCE">Maintenance</option>
                    <option value="INACTIVE">Inactive</option>
                </select>
                <label>Quantity</label>
                <input type="number" id="assetQuantity" name="quantity" min="1" required>
                <label>Price</label>
                <input type="number" id="assetPrice" name="price" min="0" step="0.01" required>
                <button type="submit" id="saveAssetBtn">Save</button>
            </form>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="modal" style="display:none;">
        <div class="modal-content report-modal-content">
            <span class="close" id="closeReportModal">&times;</span>
            <h2>Asset Report</h2>
            <div id="reportContent"></div>
            <button onclick="window.print()">Print Report</button>
        </div>
    </div>

    <footer class="main-footer">
        <div class="footer-links">
            <a href="home.php">Home</a> |
            <a href="dashboard.php">Assets</a> |
            <a href="dashboard_analytics.php">Dashboard</a> |
            <a href="logout.php">Logout</a>
        </div>
        <div class="footer-copy">&copy; Inezayase Isabelle 2025</div>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html> 