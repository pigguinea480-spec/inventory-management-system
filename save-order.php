<?php
session_start();
include('connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    try {
        // 1. Get the current price and stock of the part
        $stmt = $conn->prepare("SELECT price, stock FROM products WHERE id = :id");
        $stmt->execute([':id' => $product_id]);
        $product = $stmt->fetch();

        if ($product && $product['stock'] >= $quantity) {
            $total_price = $product['price'] * $quantity;

            // 2. Record the sale in the orders table
            $sql = "INSERT INTO orders (product_id, quantity, total_price) VALUES (:pid, :qty, :tp)";
            $insert = $conn->prepare($sql);
            $insert->execute([
                ':pid' => $product_id,
                ':qty' => $quantity,
                ':tp' => $total_price
            ]);

            // 3. Subtract the quantity from the inventory
            $update = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");
            $update->execute([':qty' => $quantity, ':id' => $product_id]);

            header("Location: ../dashboard.php?page=orders&status=success");
        } else {
            // Not enough stock!
            header("Location: ../dashboard.php?page=orders&status=error");
        }
        exit();
    } catch(PDOException $e) {
        die("Critical Error: " . $e->getMessage());
    }
}