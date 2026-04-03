<?php
session_start();
include('connection.php');

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        header("Location: ../dashboard.php?page=add-user&status=deleted");
        exit();
    } catch(PDOException $e) {
        echo "Error deleting user: " . $e->getMessage();
    }
} else {
    header("Location: ../dashboard.php?page=add-user");
}
?>