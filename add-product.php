<div class="dashboard_content_main">
    <div style="text-align: left; margin-bottom: 30px;">
        <h2 style="color: #1E3A8A; font-weight: 800;">ADD NEW PRODUCT</h2>
        <p style="color: #888;">Enter details to add a new item to your grocery shelves.</p>
    </div>

    <form action="database/save-product.php" method="POST" class="appForm">
        <div class="appFormInputContainer">
            <label>Product Name</label>
            <input type="text" name="product_name" placeholder="e.g. Mang Tomas Sauce" required />
        </div>
        <div class="appFormInputContainer">
            <label>Category</label>
            <select name="category" required>
                <option value="Canned Goods">Canned Goods</option>
                <option value="Beverages">Beverages</option>
                <option value="Snacks">Snacks</option>
                <option value="Condiments">Condiments</option>
                <option value="Dairy">Dairy</option>
            </select>
        </div>
        <div class="appFormInputContainer">
            <label>Unit Price (₱)</label>
            <input type="number" step="0.01" name="price" placeholder="0.00" required />
        </div>
        <div class="appFormInputContainer">
            <label>Initial Stock Quantity</label>
            <input type="number" name="stock" placeholder="0" required />
        </div>
        <button type="submit" class="appBtn"><i class="fa fa-plus"></i> Add to Inventory</button>
    </form>
</div>