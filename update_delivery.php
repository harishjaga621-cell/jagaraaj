<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 4)){ 
    // Admin and Logistics only
    header("Location: index.php");
    exit;
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$message = '';
if(isset($_POST['update_delivery'])){
    $delivery_id = $_POST['delivery_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE delivery SET status=? WHERE delivery_id=?");
    $stmt->bind_param("si", $status, $delivery_id);

    if($stmt->execute()){
        $message = "Delivery status updated!";
    } else {
        $message = "Error: ".$conn->error;
    }
}

// Fetch deliveries
$res = $conn->query("SELECT d.delivery_id, o.customer_name, u.name as driver, d.status
                     FROM delivery d
                     LEFT JOIN orders o ON d.order_id=o.order_id
                     LEFT JOIN users u ON d.driver_id=u.user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Delivery</title>
<style>
/* General Styles */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
}

/* Main Content */
.main-content {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

/* Heading */
.main-content h2 {
    margin-bottom: 20px;
    color: #2c3e50;
    text-align: center;
}

/* Alert Message */
.alert {
    padding: 10px 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    font-weight: bold;
}

.alert-success {
    background-color: #2ecc71;
    color: #fff;
}

.alert-error {
    background-color: #e74c3c;
    color: #fff;
}

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: center;
}

table th {
    background-color: #2980b9;
    color: #fff;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
}

/* Form inside table */
table form {
    margin: 0;
}

table select {
    padding: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

table button {
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    background-color: #3498db;
    color: #fff;
    cursor: pointer;
    transition: 0.2s;
}

table button:hover {
    background-color: #2980b9;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        margin: 20px;
        padding: 20px;
    }

    table th, table td {
        padding: 10px;
    }
}
</style>
</head>
<body>

<div class="main-content">
    <h2>Update Delivery Status</h2>
    <?php if($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Order</th>
            <th>Driver</th>
            <th>Status</th>
            <th>Update</th>
        </tr>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr>
            <form method="POST">
                <td><?= $row['delivery_id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['driver']) ?></td>
                <td>
                    <select name="status">
                        <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="Shipped" <?= $row['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                        <option value="Delivered" <?= $row['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                        <option value="Cancelled" <?= $row['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                    </select>
                </td>
                <td>
                    <input type="hidden" name="delivery_id" value="<?= $row['delivery_id'] ?>">
                    <button type="submit" name="update_delivery">Update</button>
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
