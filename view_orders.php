<?php
session_start();

/* LOGIN CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

/* DB CONNECTION */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/*
ROLE IDS 
*/

/* FETCH ORDERS */
if ($_SESSION['role_id'] == 2) { // CUSTOMER
    $orders_sql = "
        SELECT * FROM orders
        WHERE customer_email = (
            SELECT email FROM users WHERE user_id = ".$_SESSION['user_id']."
        )
        ORDER BY order_id DESC
    ";
} else { // ADMIN / SALES / ACCOUNTS
    $orders_sql = "
        SELECT * FROM orders
        ORDER BY order_id DESC
    ";
}

$orders_res = $conn->query($orders_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Orders</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>Orders</h2>
    <p><?= $_SESSION['name'] ?? '' ?></p>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="notification.php">🔔 Notifications</a>
    <a class="logout" href="../logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>Order List</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Created</th>
        </tr>

        <?php if ($orders_res->num_rows > 0): ?>
            <?php while($row = $orders_res->fetch_assoc()): ?>
            <tr>
                <td><?= $row['order_id'] ?></td>
                <td><?= $row['customer_name'] ?></td>
                <td><?= $row['customer_email'] ?></td>
                <td><?= number_format($row['total_amount'], 2) ?></td>
                <td>
                    <span class="badge <?= $row['order_status'] ?>">
                        <?= $row['order_status'] ?>
                    </span>
                </td>
                <td>
                    <?= isset($row['created_at']) ? $row['created_at'] : 'N/A' ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;">No orders found</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
