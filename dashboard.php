<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ISP Management</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #0d0d0d; color: #00ff00; display: flex; }
        .sidebar { width: 250px; background-color: #1a1a1a; height: 100vh; padding-top: 20px; position: fixed; border-right: 1px solid #00ff00; overflow-y: auto; }
        .sidebar h2 { text-align: center; color: #00ff00; margin-bottom: 30px; letter-spacing: 1px; }
        .sidebar a { display: block; padding: 15px 20px; color: #00ff00; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: #333; border-left-color: #00ff00; }
        .content { margin-left: 250px; padding: 30px; width: calc(100% - 250px); overflow-y: auto; height: 100vh; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { color: #fff; }
        .logout-btn { background-color: #ff4444; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .logout-btn:hover { background-color: #cc0000; }
        .card { background-color: #1a1a1a; padding: 20px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #00ff00; }
        .card h3 { color: #00ff00; margin-bottom: 15px; }
        .card p { color: #ccc; margin: 8px 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background-color: #1a1a1a; padding: 20px; border-radius: 5px; border: 1px solid #00ff00; text-align: center; }
        .stat-card .number { font-size: 32px; color: #00ff00; font-weight: bold; }
        .stat-card .label { color: #888; margin-top: 10px; }
        .chart-container { position: relative; height: 300px; margin-bottom: 30px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🔒 HB ADMIN</h2>
    <a href="dashboard.php" class="active">🏠 Home</a>
    <a href="clients.php">👥 Clients</a>
    <a href="billing.php">💰 Billing</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="header">
        <div>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <p style="color: #888; margin-top: 5px;">ISP Management Dashboard</p>
        </div>
        <form action="logout.php" method="POST" style="display:inline;">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="number">150</div>
            <div class="label">Active Connections</div>
        </div>
        <div class="stat-card">
            <div class="number">98%</div>
            <div class="label">Network Uptime</div>
        </div>
        <div class="stat-card">
            <div class="number">850 Mbps</div>
            <div class="label">Total Bandwidth</div>
        </div>
        <div class="stat-card">
            <div class="number">24/7</div>
            <div class="label">Support Status</div>
        </div>
    </div>

    <div class="card">
        <h3>🖥️ System Status</h3>
        <p>Network Status: <span style="color: #00ff00;">✓ Secure & Operational</span></p>
        <p>Server Load: <span style="color: #00ff00;">45%</span></p>
        <p>Database: <span style="color: #00ff00;">Connected</span></p>
        <p>Last Updated: <span style="color: #00ff00;">Just now</span></p>
    </div>

    <div class="card">
        <h3>📊 Live Bandwidth Usage</h3>
        <p>Download Speed: <span style="color: #00ff00;">50 Mbps</span></p>
        <p>Upload Speed: <span style="color: #00ff00;">20 Mbps</span></p>
        <p>Latency: <span style="color: #00ff00;">12 ms</span></p>
        <p>Packet Loss: <span style="color: #00ff00;">0%</span></p>
    </div>

    <div class="card">
        <h3>📈 Performance Metrics</h3>
        <div class="chart-container">
            <canvas id="bandwidthChart"></canvas>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('bandwidthChart').getContext('2d');
const bandwidthChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['12:00', '12:05', '12:10', '12:15', '12:20', '12:25', '12:30', '12:35', '12:40'],
        datasets: [{
            label: 'Download Speed (Mbps)',
            data: [45, 52, 48, 55, 60, 50, 58, 48, 52],
            borderColor: '#00ff00',
            backgroundColor: 'rgba(0, 255, 0, 0.1)',
            borderWidth: 2,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: { color: '#00ff00' },
                grid: { color: '#333' }
            },
            x: {
                ticks: { color: '#00ff00' },
                grid: { color: '#333' }
            }
        },
        plugins: {
            legend: {
                labels: { color: '#00ff00' }
            }
        }
    }
});
</script>

</body>
</html>