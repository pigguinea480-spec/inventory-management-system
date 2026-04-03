<?php
session_start();
require_once('connection.php'); // Same folder, no path needed

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $now        = date('Y-m-d H:i:s');

    try {
        $sql = "INSERT INTO users (first_name, last_name, email, password, created_at, updated_at) 
                VALUES (:fn, :ln, :em, :pw, :ca, :ua)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':fn' => $first_name, ':ln' => $last_name, ':em' => $email, 
            ':pw' => $password, ':ca' => $now, ':ua' => $now
        ]);

        // Redirect back to the dashboard page
        header("Location: ../dashboard.php?page=add-user&status=success");
        exit();

    } catch(PDOException $e) {
        die("Error adding user: " . $e->getMessage());
    }
}
?>
