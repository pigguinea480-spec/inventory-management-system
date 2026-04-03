<div class="dashboard_content_main">
    <div style="text-align: center; margin-bottom: 35px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">ACCOUNT SETTINGS</h2>
        <p style="color: #888; font-size: 14px;">Update your login credentials below.</p>
    </div>

    <?php
    if(isset($_GET['status'])){
        if($_GET['status'] == 'success') 
            echo '<div class="alert success" style="background:#d4edda; color:#155724; padding:10px; margin-bottom:10px; border-radius:5px;">Password updated successfully!</div>';
        
        if($_GET['status'] == 'error') 
            echo '<div class="alert error" style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:10px; border-radius:5px;">Error updating password. Try again.</div>';
        
        if($_GET['status'] == 'mismatch') 
            echo '<div class="alert error" style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:10px; border-radius:5px;">New passwords do not match!</div>';
        
        if($_GET['status'] == 'wrong_old') 
            echo '<div class="alert error" style="background:#fff3cd; color:#856404; padding:10px; margin-bottom:10px; border-radius:5px;">Current password is incorrect!</div>';
    }
    ?>

    <form action="database/update-password.php" method="POST" class="appForm" style="max-width: 500px; margin: 0 auto;">
        <div class="appFormInputContainer">
            <label>Name</label>
            <input type="text" value="<?= htmlspecialchars($_SESSION['user']) ?>" readonly style="background:#f3f4f6;" />
        </div>

        <div class="appFormInputContainer">
            <label>Current Password</label>
            <input type="password" name="old_password" required placeholder="Type current password" />
        </div>

        <div class="appFormInputContainer">
            <label>New Password</label>
            <input type="password" name="new_password" required placeholder="Enter new password" minlength="5" />
        </div>

        <div class="appFormInputContainer">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required placeholder="Re-type new password" />
        </div>

        <button type="submit" class="appBtn" style="width: 100%; margin-top: 20px;">
            <i class="fa fa-lock"></i> Update Password
        </button>
    </form>
</div>