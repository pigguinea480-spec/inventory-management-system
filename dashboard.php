<?php
session_start();

// Security: Prevent back-button access after logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is logged in
if(!isset($_SESSION['user_id'])){ 
    header("Location: login.php");
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'overview';
// Force lowercase for easier comparisons
$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'user';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IMS Dashboard | Inventory Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div id="dashboardMainContainer">
    <div class="dashboard_sidebar" id="dashboard_sidebar">
        <h3 class="dashboard_logo">IMS</h3>

        <div class="dashboard_sidebar_user">
            <?php 
                // Logic to switch between the two static icons
                if ($user_role == 'admin') {
                    // Admin icon: Blue suit with tie
                    $static_img = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
                } else {
                    // User icon: Brown hair with blue shirt
                    // Ensure you have saved the user image as 'user-avatar.png' in your images folder
                    $static_img = 'images/man-user-circle-icon.png';
                }
            ?>
            
            <img src="<?php echo $static_img; ?>" alt="Profile Picture">
            
            <span><?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <small><?php echo ucfirst($user_role); ?></small> 
        </div>

        <div class="dashboard_sidebar_menus">
            <ul class="dashboard_menu_lists">
                <li class="<?php echo ($page == 'overview') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=overview"><i class="fa-solid fa-gauge"></i> <span>Dashboard</span></a>
                </li>

                <?php if($user_role == 'admin'): ?>
                <li class="<?php echo ($page == 'add-user') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=add-user"><i class="fa-solid fa-user-plus"></i> <span>Add Users</span></a>
                </li>
                <?php endif; ?>

                <li class="<?php echo ($page == 'orders') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=orders"><i class="fa-solid fa-cart-shopping"></i> <span>Orders</span></a>
                </li>
                <li class="<?php echo ($page == 'inventory') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=inventory"><i class="fa-solid fa-warehouse"></i> <span>Inventory</span></a>
                </li>

                <?php if($user_role == 'admin'): ?>
                <li class="<?php echo ($page == 'add-product') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=add-product"><i class="fa fa-plus"></i> <span>Add Product</span></a>
                </li>
                <li class="<?php echo ($page == 'reports') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=reports"><i class="fa-solid fa-chart-line"></i> <span>Reports</span></a>
                </li>
                <?php endif; ?>

                <li class="<?php echo ($page == 'settings') ? 'active' : ''; ?>">
                    <a href="dashboard.php?page=settings"><i class="fa-solid fa-gear"></i> <span>Settings</span></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="dashboard_content_container">
        <div class="dashboard_topNav">
            <a href="#" id="toggleBtn"><i class="fa fa-bars"></i></a>
            <a href="logout.php" class="logoutBtn"><i class="fa-solid fa-power-off"></i> Logout</a>
        </div>

        <div class="dashboard_content">
            <?php
                switch ($page) {
                    case 'add-user': 
                        if($user_role == 'admin') include('pages/add-users.php'); 
                        break;
                    
                    // ADD THIS NEW CASE HERE
                    case 'edit-user': 
                        if($user_role == 'admin') include('pages/edit-user.php'); 
                        break;

                    case 'orders': 
                        include('pages/orders.php'); 
                        break;
                    case 'inventory': 
                        include('pages/inventory.php'); 
                        break;
                    case 'edit-product': // Add this case
                        if($user_role == 'admin') include('pages/edit-product.php'); 
                    break;
                    case 'add-product': 
                        if($user_role == 'admin') include('pages/add-product.php'); 
                        break;
                    case 'reports': 
                        if($user_role == 'admin') include('pages/reports.php'); 
                        break;
                    case 'settings': 
                        include('pages/settings.php'); 
                        break;
                    default: 
                        include('pages/overview.php'); 
                        break;
                }
            ?>
        </div>
    </div>
</div>

<script>
    const toggleBtn = document.getElementById("toggleBtn");
    const sidebar = document.getElementById("dashboard_sidebar");
    
    toggleBtn.addEventListener("click", function(e) {
        e.preventDefault();
        // Toggle the 'collapsed' class defined in your dashboard.css
        sidebar.classList.toggle("collapsed");
    });
</script>
</body>
</html>