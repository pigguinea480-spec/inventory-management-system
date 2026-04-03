<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $category = $_POST['category'];
    $price    = $_POST['price'];

    // FIX: Safely check if session user data is an array
    if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
        $first = $_SESSION['user']['first_name'] ?? '';
        $last  = $_SESSION['user']['last_name'] ?? '';
        $user_name = trim($first . ' ' . $last);
    } else {
        // Fallback if session is lost or structured differently
        $user_name = $_SESSION['user'] ?? 'System Admin'; 
    }

    try {
        // 1. Update product details
        $sql = "UPDATE products SET name = ?, category = ?, price = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $category, $price, $id]);

        // 2. Log the "Updated" action in history
        // We use 0 for quantity_changed because only details were edited
        $log_sql = "INSERT INTO stock_logs (product_id, quantity_changed, action_type, user_name, created_at) 
                    VALUES (?, 0, 'Updated', ?, NOW())";
        $log_stmt = $conn->prepare($log_sql);
        $log_stmt->execute([$id, $user_name]);

        header("Location: ../dashboard.php?page=inventory&status=success");
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
    exit();
}