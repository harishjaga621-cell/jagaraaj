<?php
session_start();

/* LOGIN CHECK */
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

/* DB CONNECTION */
$conn = new mysqli("localhost","root","","isdn_db");
if($conn->connect_error){
    die("Database Error: ".$conn->connect_error);
}

/* FIXED QUERY */
$sql = "
SELECT 
    d.delivery_id,
    cu.name AS customer_name,
    du.name AS driver_name,
    d.status
FROM delivery d
JOIN orders o ON d.order_id = o.order_id
JOIN users cu ON o.user_id = cu.user_id     -- customer
JOIN users du ON d.driver_id = du.user_id   -- driver
ORDER BY d.delivery_id DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Delivery Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-dark: #1e293b;
            --accent-blue: #3b82f6;
            --bg-gray: #f8fafc;
            /* Status Colors */
            --color-pending: #f59e0b;
            --color-shipped: #3b82f6;
            --color-delivered: #10b981;
            --color-cancelled: #ef4444;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #334155;
        }

        /* Sidebar - Consistent with other dashboards */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: var(--primary-navy);
            padding: 25px;
            box-sizing: border-box;
            color: #fff;
        }

        .sidebar h2 {
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
            text-align: center;
            color: var(--accent-blue);
        }

        .sidebar a {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .sidebar a:hover {
            background-color: var(--sidebar-dark);
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 50px;
        }

        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-flex h2 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--primary-navy);
        }

        /* Modern Table Styling */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
            color: #1e293b;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        /* Dynamic Status Badges */
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status.Pending { background: #fff7ed; color: var(--color-pending); border: 1px solid #fed7aa; }
        .status.Shipped { background: #eff6ff; color: var(--color-shipped); border: 1px solid #dbeafe; }
        .status.Delivered { background: #ecfdf5; color: var(--color-delivered); border: 1px solid #a7f3d0; }
        .status.Cancelled { background: #fef2f2; color: var(--color-cancelled); border: 1px solid #fecaca; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN System</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="view_orders.php">Active Orders</a>
    <a href="delivery_status.php" style="color: #fff; background: var(--sidebar-dark);">Delivery Tracking</a>
    <a href="report.php">Performance Reports</a>
    <a href="logout.php" style="color: #f87171; margin-top: 40px;">Logout</a>
</div>

<div class="main-content">
    <div class="header-flex">
        <h2>Live Delivery Tracking</h2>
        <div style="font-size: 0.85rem; color: #64748b;">
            Monitoring 5 Regional Distribution Centres (RDCs)
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Retailer / Customer</th>
                    <th>Assigned Driver</th>
                    <th>Current Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="font-weight: 600; color: var(--accent-blue);">#DLV-<?= $row['delivery_id'] ?></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 8px; height: 8px; background: #94a3b8; border-radius: 50%;"></div>
                                <?= htmlspecialchars($row['driver_name']) ?>
                            </div>
                        </td>
                        <td>
                            <span class="status <?= $row['status'] ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #94a3b8; padding: 40px;">
                            No active deliveries found in the network.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>