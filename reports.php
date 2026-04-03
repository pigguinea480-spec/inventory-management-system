<div class="dashboard_content_main">
    <div style="text-align: left; margin-bottom: 30px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">SYSTEM REPORTS</h2>
        <p style="color: #888; font-size: 14px;">Analytics and current stock valuation.</p>
    </div>

    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <h3 style="color: #dc2626; margin-bottom: 15px;"><i class="fa fa-exclamation-triangle"></i> Low Stock Alerts</h3>
            <table class="userListTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Current Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include('database/connection.php');
                    $lowStock = $conn->query("SELECT name, stock FROM products WHERE stock <= 25 ORDER BY stock ASC")->fetchAll();
                    if($lowStock) {
                        foreach($lowStock as $item) {
                            echo "<tr><td>{$item['name']}</td><td style='color:red; font-weight:bold;'>{$item['stock']}</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2'>All items are well stocked.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <h3 style="color: #059669; margin-bottom: 15px;"><i class="fa fa-dollar-sign"></i> Inventory Value by Category</h3>
            <table class="userListTable">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Total Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $valuations = $conn->query("SELECT category, SUM(price * stock) as total_value FROM products GROUP BY category ORDER BY total_value DESC")->fetchAll();
                    if($valuations) {
                        foreach($valuations as $val) {
                            echo "<tr><td>{$val['category']}</td><td>$" . number_format($val['total_value'], 2) . "</td></tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>