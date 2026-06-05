<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}
include 'db.php';

$sql = "SELECT b.id, u.username, u.email, b.amount, b.status, b.due_date FROM billing b JOIN users u ON b.user_id = u.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing - ISP Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #0d0d0d; color: #00ff00; display: flex; }
        .sidebar { width: 250px; background-color: #1a1a1a; height: 100vh; padding-top: 20px; position: fixed; border-right: 1px solid #00ff00; overflow-y: auto; }
        .sidebar h2 { text-align: center; color: #00ff00; margin-bottom: 30px; letter-spacing: 1px; }
        .sidebar a { display: block; padding: 15px 20px; color: #00ff00; text-decoration: none; border-left: 3px solid transparent; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: #333; border-left-color: #00ff00; }
        .content { margin-left: 250px; padding: 30px; width: calc(100% - 250px); overflow-y: auto; height: 100vh; }
        .header { margin-bottom: 30px; }
        .header h1 { color: #fff; }
        table { width: 100%; border-collapse: collapse; background-color: #1a1a1a; border: 1px solid #00ff00; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #333; }
        th { background-color: #00ff00; color: #0d0d0d; font-weight: bold; }
        tr:hover { background-color: #222; }
        td { color: #ccc; }
        .status-paid { color: #00ff00; }
        .status-pending { color: #ffaa00; }
        .empty { text-align: center; padding: 40px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🔒 HB ADMIN</h2>
    <a href="dashboard.php">🏠 Home</a>
    <a href="clients.php">👥 Clients</a>
    <a href="billing.php" class="active">💰 Billing</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="header">
        <h1>💰 Billing Information</h1>
        <p style="color: #888; margin-top: 5px;">Manage client billing and payment status</p>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Client Name</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Due Date</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $status_class = ($row['status'] == 'Paid') ? 'status-paid' : 'status-pending';
                echo "<tr>";
                echo "<td>#" . $row["id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td>\$" . number_format($row["amount"], 2) . "</td>";
                echo "<td><span class='" . $status_class . "'><strong>" . $row["status"] . "</strong></span></td>";
                echo "<td>" . date('M d, Y', strtotime($row["due_date"])) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='empty'>No billing records found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</div>

</body>
</html>