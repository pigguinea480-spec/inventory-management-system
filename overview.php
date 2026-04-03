<?php
include('database/connection.php');

// Fetch basic stats
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$productCount = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$orderCount = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $conn->query("SELECT SUM(total_price) FROM orders")->fetchColumn() ?: 0.00;
?>

<div class="dashboard_content_main">
    <div style="margin-bottom: 30px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">Welcome Back, <?php echo $_SESSION['user']; ?> 👋</h2>
        <p style="color: #888; font-size: 14px;">Here is what's happening with your inventory today.</p>
    </div>

    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 40px;">
        <div style="flex: 1; min-width: 200px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #2563EB;">
            <p style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase;">Total Users</p>
            <h3 style="color: #1E3A8A; font-size: 32px; margin-top: 10px;"><?php echo $userCount; ?></h3>
        </div>
        
        <div style="flex: 1; min-width: 200px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #10B981;">
            <p style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase;">Total Products</p>
            <h3 style="color: #1E3A8A; font-size: 32px; margin-top: 10px;"><?php echo $productCount; ?></h3>
        </div>

        <div style="flex: 1; min-width: 200px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #F59E0B;">
            <p style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase;">Total Orders</p>
            <h3 style="color: #1E3A8A; font-size: 32px; margin-top: 10px;"><?php echo $orderCount; ?></h3>
        </div>

        <div style="flex: 1; min-width: 200px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #8B5CF6;">
            <p style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase;">Total Revenue</p>
            <h3 style="color: #1E3A8A; font-size: 32px; margin-top: 10px;">₱<?php echo number_format($totalRevenue, 2); ?></h3>
        </div>
    </div>
</div>