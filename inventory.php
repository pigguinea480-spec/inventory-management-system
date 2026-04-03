<?php
include('database/connection.php');
// Ensure session is started at the top of your main index/dashboard file
$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'user';
?>

<div class="dashboard_content_main">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800; margin: 0;">GROCERY INVENTORY</h2>
            <p style="color: #888; font-size: 14px; margin: 5px 0 0 0;">Real-time stock monitoring and control.</p>
        </div>
        <?php if($user_role == 'admin'): ?>
            <a href="dashboard.php?page=add-product" class="appBtn" style="padding: 10px 15px; background: #1E3A8A; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px;">
                <i class="fa fa-plus"></i> Add New Product
            </a>
        <?php endif; ?>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="registrationStatus" style="margin-bottom: 20px; padding: 15px; background: #D1FAE5; color: #065F46; border-radius: 8px; border-left: 5px solid #10B981;">
            <b>Success!</b> The inventory has been updated.
        </div>
    <?php endif; ?>

    <table class="userListTable" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <?php if($user_role == 'admin'): ?>
                    <th>Quick Adjust</th>
                    <th style="text-align: center;">Action</th> 
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
                $stmt = $conn->query("SELECT * FROM products ORDER BY category ASC, name ASC");
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if(count($products) > 0):
                    foreach ($products as $index => $item):
                        $stock = (int)$item['stock'];
                        if($stock <= 0) { $status = "Out of Stock"; $color = "#EF4444"; }
                        elseif($stock <= 20) { $status = "Low Stock"; $color = "#F59E0B"; }
                        else { $status = "In Stock"; $color = "#10B981"; }
            ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td>₱<?= number_format($item['price'], 2) ?></td>
                    <td><?= $stock ?></td>
                    <td><span style="color:<?= $color ?>; font-weight:bold;"><?= $status ?></span></td>
                    
                    <?php if($user_role == 'admin'): ?>
                        <td>
                            <form action="database/update-stock.php" method="POST" style="display:flex; gap:5px; align-items:center; margin:0;">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="number" name="qty" placeholder="Qty" style="width:55px; padding:5px; border:1px solid #ddd; border-radius:4px;" min="1" required>
                                <button type="submit" name="action" value="add" title="Add Stock" style="background:#10B981; color:white; border:none; padding:5px 8px; border-radius:4px; cursor:pointer;"><i class="fa fa-plus"></i></button>
                                <button type="submit" name="action" value="remove" title="Remove Stock" style="background:#EF4444; color:white; border:none; padding:5px 8px; border-radius:4px; cursor:pointer;"><i class="fa fa-minus"></i></button>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <a href="dashboard.php?page=edit-product&id=<?= $item['id'] ?>" style="color: #1E3A8A; font-size: 16px;" title="Edit Product Details">
                                <i class="fa fa-pencil"></i>
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="8" style="text-align:center; padding: 20px; color: #888;">No products found in inventory.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 60px; border-top: 2px solid #f4f6fb; padding-top: 30px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #1E3A8A; font-size: 20px;"></i>
            <h2 style="color: #1E3A8A; font-size: 20px; font-weight: 700; margin: 0;">Recent Inventory History</h2>
        </div>

        <table class="userListTable" style="width: 100%;">
            <thead>
                <tr>
                    <th style="background: #1E3A8A;">Log ID</th>
                    <th style="background: #1E3A8A;">Item</th>
                    <th style="background: #1E3A8A;">Qty Change</th>
                    <th style="background: #1E3A8A;">Type</th>
                    <th style="background: #1E3A8A;">By</th>
                    <th style="background: #1E3A8A;">Time</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $log_sql = "SELECT l.*, p.name as product_name FROM stock_logs l 
                                LEFT JOIN products p ON l.product_id = p.id 
                                ORDER BY l.created_at DESC LIMIT 10";
                    $log_stmt = $conn->query($log_sql);
                    $logs = $log_stmt->fetchAll(PDO::FETCH_ASSOC);

                    if(count($logs) > 0):
                        foreach ($logs as $log):
                            $action = $log['action_type'];
                            $p_name = $log['product_name'] ?? '<i style="color:gray;">Deleted Product</i>';
                            
                            // Logic for colors, symbols, and labels
                            if ($action === 'Added') {
                                $row_color = '#10B981'; // Green
                                $qty_display = '+' . $log['quantity_changed'];
                            } elseif ($action === 'Removed') {
                                $row_color = '#EF4444'; // Red
                                $qty_display = '-' . $log['quantity_changed'];
                            } else {
                                // For "Updated" or other edits
                                $row_color = '#1E3A8A'; // Blue
                                $qty_display = '—';     // No quantity change for edits
                            }
                ?>
                    <tr>
                        <td style="font-size:11px; color:#888;">#LOG-<?= $log['id'] ?></td>
                        <td style="color: #1E3A8A; font-weight: 500;"><?= htmlspecialchars($p_name) ?></td>
                        <td style="font-weight: bold; color: <?= $row_color ?>;"><?= $qty_display ?></td>
                        <td style="font-weight: 500;"><?= $action ?: 'Updated' ?></td>
                        <td><?= htmlspecialchars($log['user_name']) ?></td>
                        <td><?= date('M d, h:i A', strtotime($log['created_at'])) ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="6" style="text-align:center; padding: 20px; color: #888;">No history logs available yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>