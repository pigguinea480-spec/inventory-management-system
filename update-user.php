<?php
session_start();
include('connection.php');

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        if(!empty($password)) {
            // Hash the new password if they typed one
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email, password = :password WHERE id = :id");
            $stmt->bindParam(':password', $hashed_password);
        } else {
            // Update everything EXCEPT the password
            $stmt = $conn->prepare("UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email WHERE id = :id");
        }

        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        header("Location: ../dashboard.php?page=add-user&status=updated");
        exit();

    } catch(PDOException $e) {
        echo "Error updating user: " . $e->getMessage();
    }
}
?>