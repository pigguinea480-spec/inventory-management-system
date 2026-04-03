<?php
session_start();
include('connection.php');

// DEBUG: If you see this message, the file is at least opening correctly.
// if (!isset($_SESSION['user_id'])) { die("Error: No User ID found. You MUST logout and log back in."); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $uid = $_SESSION['user_id'];
    $role = $_SESSION['role'];

    // 1. Check matching
    if ($new_pass !== $confirm_pass) {
        header("Location: ../dashboard.php?page=settings&status=mismatch");
        exit();
    }

    try {
        $table = (strtolower($role) === 'admin') ? 'admin' : 'users';
        
        // 2. Fetch current pass
        $stmt = $conn->prepare("SELECT password FROM $table WHERE id = ?");
        $stmt->execute([$uid]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $db_pass = $user['password'];
            
            // Verify old pass (Admin = plain, User = hash)
            $is_valid = (strtolower($role) === 'admin') ? ($old_pass === $db_pass) : password_verify($old_pass, $db_pass);

            if (!$is_valid) {
                header("Location: ../dashboard.php?page=settings&status=wrong_old");
                exit();
            }

            // 3. Update
            $final_pass = (strtolower($role) === 'admin') ? $new_pass : password_hash($new_pass, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE $table SET password = ? WHERE id = ?");
            $update->execute([$final_pass, $uid]);

            header("Location: ../dashboard.php?page=settings&status=success");
            exit();
        }
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}