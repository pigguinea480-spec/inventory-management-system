<?php
session_start();
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include('database/connection.php');

    $email = trim($_POST['username']); 
    $password = trim($_POST['password']);

    // Clear any previous session data before starting a new login
    $_SESSION = array();

    // 1. Check ADMIN table
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $password === $admin['password']) {
        $_SESSION['user_id'] = $admin['id']; 
        $_SESSION['user'] = $admin['first_name'] . ' ' . $admin['last_name'];
        $_SESSION['role'] = 'Admin'; // Keep this capitalized
        header("Location: dashboard.php");
        exit();
    }

    // 2. Check USERS table
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id']; 
        $_SESSION['user'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['role'] = 'User'; // Keep this capitalized
        header("Location: dashboard.php");
        exit();
    }

    $error_message = "Invalid email or password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Login - Inventory Management System</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body id="loginBody">
    <div class="container">
        <div class="loginHeader">
            <p>Inventory Management System</p>
        </div>
        <div class="loginFormContainer">
            <form action="login.php" method="POST">
                <?php if($error_message != ''): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #f5c6cb; text-align: center;">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <div class="loginInputsContainer">
                    <label>Username (Email)</label>
                    <input placeholder="Enter your email" name="username" type="text" required />
                </div>
                <div class="loginInputsContainer">
                    <label>Password</label>
                    <input placeholder="Enter your password" name="password" type="password" required />
                </div>
                <div>
                    <button type="submit" class="loginBtn">Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>