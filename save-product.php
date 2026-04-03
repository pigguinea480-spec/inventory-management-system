<?php
session_start();
include('connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // This matches the "product_name" we set in the form above
    $name = isset($_POST['product_name']) ? trim($_POST['product_name']) : ''; 
    $category = $_POST['category'];
    $price = $_POST['price'];
    $added_stock = (int)$_POST['stock'];

    if (empty($name)) {
        die("Error: Product name cannot be blank.");
    }

    try {
        // 1. Check if the product already exists
        $stmt = $conn->prepare("SELECT id, stock FROM products WHERE name = ?");
        $stmt->execute([$name]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // 2. MATH: New Total = Old Stock + Added Stock
            $new_total = $existing['stock'] + $added_stock;
            
            // 3. Update the existing row
            $update = $conn->prepare("UPDATE products SET stock = ?, price = ?, category = ? WHERE id = ?");
            $update->execute([$new_total, $price, $category, $existing['id']]);
            header("Location: ../dashboard.php?page=inventory&status=updated");
        } else {
            // 4. Insert as new if it doesn't exist
            $insert = $conn->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
            $insert->execute([$name, $category, $price, $added_stock]);
            header("Location: ../dashboard.php?page=inventory&status=success");
        }
    } catch (PDOException $e) {
        header("Location: ../dashboard.php?page=inventory&status=error");
    }
    exit();
}