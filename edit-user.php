<?php
include('database/connection.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$userData) {
        echo "<h2 style='text-align:center; color:red;'>User not found!</h2>";
        exit;
    }
} else {
    echo "<h2 style='text-align:center; color:red;'>No User ID Provided!</h2>";
    exit;
}
?>

<div class="dashboard_content_main">
    <div style="text-align: center; margin-bottom: 35px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">EDIT USER</h2>
        <p style="color: #888; font-size: 14px;">Update details for <?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></p>
    </div>

    <form action="database/update-user.php" method="POST" class="appForm">
        <input type="hidden" name="id" value="<?php echo $userData['id']; ?>">
        
        <div class="appFormInputContainer">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($userData['first_name']); ?>" required />
        </div>

        <div class="appFormInputContainer">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($userData['last_name']); ?>" required />
        </div>

        <div class="appFormInputContainer">
            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($userData['email']); ?>" required />
        </div>

        <div class="appFormInputContainer">
            <label>Password <small style="text-transform:none; color:#888;">(Leave blank to keep current password)</small></label>
            <input type="password" name="password" placeholder="Enter new password" />
        </div>

        <button type="submit" class="appBtn">
            <i class="fa fa-save"></i> Update User
        </button>
        
        <a href="dashboard.php?page=add-user" style="display:block; text-align:center; margin-top:20px; color:#555; text-decoration:none; font-weight:bold;">
            <i class="fa fa-arrow-left"></i> Cancel and Go Back
        </a>
    </form>
</div>