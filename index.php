<?php
session_start();
$host="localhost";$user="root";$pass="";$db="isdn_db";
$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$error = '';
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT user_id,name,password,role_id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows===1){
        $user = $res->fetch_assoc();
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id']=$user['user_id'];
            $_SESSION['name']=$user['name'];
            $_SESSION['role_id']=$user['role_id'];
            // Role-based redirect
            switch($user['role_id']){
                case 1: header("Location: admin_dashboard.php"); break;
                case 2: header("Location: sales_dashboard.php"); break;
                case 3: header("Location: rdc_dashboard.php"); break;
                case 4: header("Location: logistics_dashboard.php"); break;
                case 5: header("Location: driver_dashboard.php"); break;
                case 6: header("Location: accounts_dashboard.php"); break;
                case 7: header("Location: customer_dashboard.php"); break;
            }
            exit;
        } else $error="Invalid password!";
    } else $error="User not found!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Central Access Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --isdn-primary: #1e3a8a;
            --isdn-accent: #3b82f6;
            --text-dark: #1e293b;
            --bg-soft: #f8fafc;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-soft);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        /* Modern Login Container */
        .login-container {
            background: #fff;
            display: flex;
            width: 900px;
            height: 550px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        /* Left Side: Branding/Visual */
        .login-visual {
            flex: 1;
            background: linear-gradient(135deg, var(--isdn-primary), var(--isdn-accent));
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
            position: relative;
        }

        .login-visual h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .login-visual p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* Right Side: Form */
        .main-content {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
        }

        .main-content h2 {
            font-size: 1.8rem;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .input-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }

        input {
            padding: 14px;
            font-size: 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.2s;
            background-color: #fcfcfd;
        }

        input:focus {
            border-color: var(--isdn-accent);
            outline: none;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            background-color: #fff;
        }

        button {
            padding: 14px;
            background-color: var(--isdn-primary);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background-color: var(--isdn-accent);
            transform: translateY(-1px);
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
        }

        .register-link {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #64748b;
            text-align: center;
        }

        .register-link a {
            color: var(--isdn-accent);
            text-decoration: none;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-container { width: 95%; height: auto; }
            .login-visual { display: none; }
            .main-content { padding: 40px 20px; }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-visual">
        <h1>ISDN</h1>
        <p>IslandLink Sales Distribution Network</p>
        <div style="margin-top: 40px; font-size: 0.9rem; opacity: 0.8;">
            Centralizing logistics, procurement, and distribution across all five provinces.
        </div>
    </div>

    <div class="main-content">
        <h2>Welcome back</h2>
        <p class="subtitle">Please enter your credentials to access the portal.</p>

        <?php if($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="name@islandlink.com" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login">Sign In to Dashboard</button>
        </form>

        <p class="register-link">
            New to the network? <a href="register.php">Create an account</a>
        </p>
    </div>
</div>

</body>
</html>