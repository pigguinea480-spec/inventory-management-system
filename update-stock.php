<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $qty_change = (int)$_POST['qty'];
    $action     = $_POST['action'];

    // --- SAFE USERNAME CHECK ---
    // This prevents the "Cannot access offset of type string" error
    if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
        $first = $_SESSION['user']['first_name'] ?? '';
        $last  = $_SESSION['user']['last_name'] ?? '';
        $user_name = trim($first . ' ' . $last);
    } else {
        // If the session just contains a name as text, use it directly
        $user_name = isset($_SESSION['user']) ? $_SESSION['user'] : 'Admin';
    }

    try {
        // 1. Get current stock
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            $current_stock = (int)$product['stock'];
            $action_type = ($action === 'add') ? 'Added' : 'Removed';
            
            // 2. Calculate new stock
            if ($action === 'add') {
                $new_stock = $current_stock + $qty_change;
            } else {
                $new_stock = max(0, $current_stock - $qty_change);
            }

            // 3. Update the stock
            $update = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $update->execute([$new_stock, $product_id]);

            // 4. Log the action
            $log = $conn->prepare("INSERT INTO stock_logs (product_id, quantity_changed, action_type, user_name, created_at) VALUES (?, ?, ?, ?, NOW())");
            $log->execute([$product_id, $qty_change, $action_type, $user_name]);

            header("Location: ../dashboard.php?page=inventory&status=success");
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
    exit();
}