<?php
session_start();

/* ADMIN ONLY */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: index.php");
    exit;
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "isdn_db");
if ($conn->connect_error) {
    die("Database Connection Failed");
}

$msg = "";

/* ADD DRIVER */
if (isset($_POST['add_driver'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password, role_id)
        VALUES (?, ?, ?, 5)
    ");
    $stmt->bind_param("sss", $name, $email, $pass);

    if ($stmt->execute()) {
        $msg = "Driver added successfully!";
    } else {
        $msg = "Error: Email already exists!";
    }
}

/* FETCH DRIVERS */
$drivers = $conn->query("
    SELECT user_id, name, email
    FROM users
    WHERE role_id = 5
    ORDER BY user_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Fleet Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-dark: #1e293b;
            --accent-blue: #2563eb;
            --bg-gray: #f8fafc;
            --success: #10b981;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #334155;
        }

        /* Sidebar - Consistent Corporate Layout */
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
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px;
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

        /* Main Content Grid */
        .main-content {
            margin-left: 250px;
            padding: 50px;
            max-width: 1200px;
        }

        .header-section {
            margin-bottom: 30px;
        }

        .header-section h2 {
            font-size: 1.8rem;
            color: var(--primary-navy);
            margin: 0;
        }

        .grid-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            align-items: start;
        }

        /* Form Card */
        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .card h3 {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: var(--sidebar-dark);
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #fcfcfd;
            font-size: 0.95rem;
        }

        input:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        button {
            width: 100%;
            padding: 12px;
            background: var(--accent-blue);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #1d4ed8;
        }

        /* Drivers Table */
        .table-container {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            padding: 15px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .driver-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #dbeafe;
            color: var(--accent-blue);
            border-radius: 50%;
            font-weight: bold;
            font-size: 0.8rem;
            margin-right: 10px;
        }

        .message {
            background: #ecfdf5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #a7f3d0;
            font-weight: 500;
        }

        @media (max-width: 1024px) {
            .grid-container { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN GLOBAL</h2>
    <a href="admin_dashboard.php">Dashboard Overview</a>
    <a href="driver_management.php" style="background: var(--sidebar-dark); color: #fff;">Fleet Registry</a>
    <a href="view_orders.php">Logistics Tracking</a>
    <a href="report.php">Performance Data</a>
    <a href="logout.php" style="color: #f87171; margin-top: 40px;">Logout</a>
</div>

<div class="main-content">
    <div class="header-section">
        <h2>Fleet Management</h2>
        <p style="color: #64748b;">Manage logistics personnel across the island's five RDCs.</p>
    </div>

    <?php if($msg): ?>
        <div class="message">✓ <?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="grid-container">
        <div class="card">
            <h3>Register New Driver</h3>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Corporate Email" required>
                <input type="password" name="password" placeholder="Assign Password" required>
                <button name="add_driver">Register into System</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Personnel Name</th>
                        <th>Email Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($d = $drivers->fetch_assoc()): ?>
                    <tr>
                        <td style="color: #94a3b8; font-weight: 600;">#<?= $d['user_id'] ?></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <div class="driver-badge"><?= strtoupper(substr($d['name'], 0, 1)) ?></div>
                                <?= htmlspecialchars($d['name']) ?>
                            </div>
                        </td>
                        <td style="color: #64748b;"><?= htmlspecialchars($d['email']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>