<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 5) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli("localhost","root","","isdn_db");
if ($conn->connect_error) die("DB Error");

/* UPDATE STATUS */
if(isset($_POST['update'])) {
    $delivery_id = $_POST['delivery_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE delivery SET status=?
        WHERE delivery_id=? AND driver_id=?
    ");
    $stmt->bind_param("sii",$status,$delivery_id,$_SESSION['user_id']);
    $stmt->execute();
}

/* FETCH ASSIGNED DELIVERIES */
$result = $conn->query("
    SELECT d.delivery_id, d.status,
           o.order_id, o.customer_name, o.total_amount
    FROM delivery d
    JOIN orders o ON d.order_id = o.order_id
    WHERE d.driver_id = ".$_SESSION['user_id']."
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN Driver | Route Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --isdn-blue: #2563eb;
            --success-green: #10b981;
            --warning-amber: #f59e0b;
            --bg-gray: #f1f5f9;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
        }

        /* Responsive Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 240px;
            height: 100vh;
            background-color: var(--primary-navy);
            padding: 24px;
            box-sizing: border-box;
            color: #fff;
            z-index: 1000;
        }

        .sidebar h2 {
            font-size: 1.25rem;
            color: var(--isdn-blue);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar .driver-name {
            font-size: 0.85rem;
            color: #94a3b8;
            margin-bottom: 40px;
            display: block;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 10px;
            background: rgba(255,255,255,0.05);
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: var(--isdn-blue);
            color: #fff;
        }

        .sidebar a.logout {
            margin-top: 40px;
            color: #f87171;
            background: rgba(239, 68, 68, 0.1);
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 40px;
        }

        .main-content h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--primary-navy);
        }

        /* Mobile-Friendly Table/Card List */
        .delivery-table-container {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            padding: 18px;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .order-id { font-weight: 600; color: var(--isdn-blue); }
        .amount { font-weight: 700; color: var(--primary-navy); }

        /* Modern Select & Button */
        select {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            font-family: inherit;
            font-weight: 500;
            cursor: pointer;
        }

        button[name="update"] {
            padding: 8px 16px;
            background-color: var(--isdn-blue);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button[name="update"]:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Mobile Optimization */
        @media (max-width: 900px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .delivery-table-container {
                overflow-x: auto;
            }
            th, td {
                padding: 12px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN Driver</h2>
    <span class="driver-name">Logged in as: <strong><?= htmlspecialchars($_SESSION['name']) ?></strong></span>
    
    <a href="driver_deliveries.php">Active Routes</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main-content">
    <h2>My Assigned Deliveries</h2>

    <div class="delivery-table-container">
        <table>
            <thead>
                <tr>
                    <th>Delivery ID</th>
                    <th>Customer Name</th>
                    <th>Total LKR</th>
                    <th>Set Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td class="order-id">#DLV-<?= $row['delivery_id'] ?></td>
                        <td>
                            <div style="font-weight: 500;"><?= htmlspecialchars($row['customer_name']) ?></div>
                            <div style="font-size: 0.75rem; color: #64748b;">Ref: #ORD-<?= $row['order_id'] ?></div>
                        </td>
                        <td class="amount"><?= number_format($row['total_amount'], 2) ?></td>
                        <td>
                            <select name="status">
                                <option value="Pending" <?= $row['status']=="Pending"?"selected":"" ?>>Pending</option>
                                <option value="Shipped" <?= $row['status']=="Shipped"?"selected":"" ?>>Shipped</option>
                                <option value="Delivered" <?= $row['status']=="Delivered"?"selected":"" ?>>Delivered</option>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" name="delivery_id" value="<?= $row['delivery_id'] ?>">
                            <button type="submit" name="update">Update</button>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>