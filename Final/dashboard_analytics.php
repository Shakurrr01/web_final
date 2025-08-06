<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
require 'php/db.php';

// Fetch asset stats
$total = $active = $inactive = $maintenance = 0;
$type_counts = [];
$res = $conn->query("SELECT status, COUNT(*) as count FROM assets GROUP BY status");
$status_data = ['ACTIVE' => 0, 'INACTIVE' => 0, 'MAINTENANCE' => 0];
while ($row = $res->fetch_assoc()) {
    $total += $row['count'];
    $status_data[$row['status']] = $row['count'];
    if ($row['status'] === 'ACTIVE') $active = $row['count'];
    if ($row['status'] === 'INACTIVE') $inactive = $row['count'];
    if ($row['status'] === 'MAINTENANCE') $maintenance = $row['count'];
}
$res2 = $conn->query("SELECT type, COUNT(*) as count FROM assets GROUP BY type");
while ($row = $res2->fetch_assoc()) {
    $type_counts[$row['type']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AssetPro - Analytics Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .chart-container {
            background: #f8fdff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            min-height: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
            font-size: 1.2rem;
            margin-bottom: 32px;
            padding: 24px 0;
        }
        .chart-canvas {
            max-width: 420px;
            width: 100%;
            height: 260px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header class="main-header">
        <div class="logo">AssetPro</div>
        <nav>
            <a href="home.php">Home</a>
            <a href="dashboard.php">Assets</a>
            <a href="dashboard_analytics.php" class="active">Dashboard</a>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </header>
    <main class="dashboard-main">
        <h1 style="margin-bottom: 24px; color: #1a8a7b;">Analytics Dashboard</h1>
        <div class="summary-cards" style="display: flex; gap: 32px; margin-bottom: 32px; flex-wrap: wrap;">
            <div class="summary-card" style="background:#fff; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,0.07); padding:32px 28px; min-width:200px; flex:1;">
                <div style="font-size:2.2rem; color:#1a8a7b; font-weight:bold;"><?= $total ?></div>
                <div style="color:#888; font-size:1.1rem;">Total Assets</div>
            </div>
            <div class="summary-card" style="background:#e0f3fa; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,0.07); padding:32px 28px; min-width:200px; flex:1;">
                <div style="font-size:2.2rem; color:#1a8a7b; font-weight:bold;"><?= $active ?></div>
                <div style="color:#1a8a7b; font-size:1.1rem;">Active</div>
            </div>
            <div class="summary-card" style="background:#ffe5e5; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,0.07); padding:32px 28px; min-width:200px; flex:1;">
                <div style="font-size:2.2rem; color:#e74c3c; font-weight:bold;"><?= $inactive ?></div>
                <div style="color:#e74c3c; font-size:1.1rem;">Inactive</div>
            </div>
            <div class="summary-card" style="background:#ffe5b4; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,0.07); padding:32px 28px; min-width:200px; flex:1;">
                <div style="font-size:2.2rem; color:#ff9800; font-weight:bold;"><?= $maintenance ?></div>
                <div style="color:#ff9800; font-size:1.1rem;">Maintenance</div>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="statusPieChart" class="chart-canvas"></canvas>
        </div>
        <div class="chart-container">
            <canvas id="typeBarChart" class="chart-canvas"></canvas>
        </div>
        <div style="color:#888; font-size:1.05rem;">More analytics and charts can be added here as needed.</div>
    </main>
    <footer class="main-footer">
        <div class="footer-links">
            <a href="home.php">Home</a> |
            <a href="dashboard.php">Assets</a> |
            <a href="dashboard_analytics.php">Dashboard</a> |
            <a href="logout.php">Logout</a>
        </div>
        <div class="footer-copy">&copy; Inezayase Isabelle 2025</div>
    </footer>
    <script>
        // Data from PHP
        const statusData = <?= json_encode(array_values($status_data)) ?>;
        const statusLabels = ['Active', 'Inactive', 'Maintenance'];
        const statusColors = ['#1a8a7b', '#e74c3c', '#ff9800'];

        const typeLabels = <?= json_encode(array_keys($type_counts)) ?>;
        const typeData = <?= json_encode(array_values($type_counts)) ?>;
        const typeColors = ['#1a8a7b', '#3498db', '#ff9800', '#e74c3c', '#2ecc71'];

        // Pie Chart for Asset Status
        new Chart(document.getElementById('statusPieChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors,
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Bar Chart for Asset Types
        new Chart(document.getElementById('typeBarChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: typeLabels,
                datasets: [{
                    label: 'Assets',
                    data: typeData,
                    backgroundColor: typeColors,
                }]
            },
            options: {
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html> 