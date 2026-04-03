<?php 
    if(isset($_GET['status'])){
        if($_GET['status'] == 'success'){
            echo '<div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 8px; border: 1px solid #c3e6cb; text-align: center; font-weight: bold;">
                    <i class="fa fa-check-circle"></i> Sale Recorded Successfully!
                  </div>';
        } elseif($_GET['status'] == 'error'){
            echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 8px; border: 1px solid #f5c6cb; text-align: center; font-weight: bold;">
                    <i class="fa fa-exclamation-triangle"></i> ERROR: Not enough stock! (Check inventory)
                  </div>';
        }
    }
?>

<div class="dashboard_content_main">
    <div style="text-align: center; margin-bottom: 35px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">NEW SALE / CHECKOUT</h2>
        <p style="color: #888; font-size: 14px;">Select the grocery items purchased by the customer.</p>
    </div>

    <form action="database/save-order.php" method="POST" class="appForm">
        <div class="appFormInputContainer">
            <label>Select Item</label>
            <select name="product_id" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid #ccc;">
                <option value="">-- Choose Grocery Item --</option>
                <?php
                include('database/connection.php');
                $products = $conn->query("SELECT id, name, price, stock FROM products WHERE stock > 0")->fetchAll();
                foreach($products as $p) {
                    echo "<option value='{$p['id']}'>{$p['name']} - ₱" . number_format($p['price'], 2) . " (Stock: {$p['stock']})</option>";
                }
                ?>
            </select>
        </div>

        <div class="appFormInputContainer">
            <label>Quantity</label>
            <input type="number" name="quantity" min="1" value="1" required 
                style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;" />
        </div>

        <button type="submit" class="appBtn"><i class="fa fa-shopping-cart"></i> Complete Sale</button>
    </form>

    <div class="userListSection" style="margin-top: 50px;">
        <h3 style="color: #1E3A8A;"><i class="fa fa-history"></i> Recent Sales History</h3>
        <table class="userListTable">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Total (PHP)</th>
                    <th>Time of Sale</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt = $conn->prepare("SELECT o.id, p.name, o.quantity, o.total_price, o.order_date 
                                            FROM orders o JOIN products p ON o.product_id = p.id 
                                            ORDER BY o.order_date DESC LIMIT 5");
                    $stmt->execute();
                    $orders = $stmt->fetchAll();
                    foreach ($orders as $o) {
                        echo "<tr>";
                        echo "<td>#INV-" . $o['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($o['name']) . "</td>";
                        echo "<td>" . $o['quantity'] . "</td>";
                        echo "<td>₱" . number_format($o['total_price'], 2) . "</td>";
                        echo "<td>" . date('h:i A', strtotime($o['order_date'])) . "</td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>