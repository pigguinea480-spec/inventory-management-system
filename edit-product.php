<?php
include('database/connection.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$product) {
        echo "<h2 style='text-align:center; color:red;'>Product not found!</h2>";
        exit;
    }
}
?>

<div class="dashboard_content_main">
    <div style="text-align: center; margin-bottom: 35px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">EDIT PRODUCT</h2>
        <p style="color: #888; font-size: 14px;">Updating details for: <?php echo htmlspecialchars($product['name']); ?></p>
    </div>

    <form action="database/update-product-details.php" method="POST" class="appForm">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        
        <div class="appFormInputContainer">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required />
        </div>

        <div class="appFormInputContainer">
            <label>Category</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required />
        </div>

        <div class="appFormInputContainer">
            <label>Price (₱)</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required />
        </div>

        <button type="submit" class="appBtn">
            <i class="fa fa-save"></i> Save Changes
        </button>
        
        <a href="dashboard.php?page=inventory" style="display:block; text-align:center; margin-top:20px; color:#555; text-decoration:none; font-weight:bold;">
            <i class="fa fa-arrow-left"></i> Cancel
        </a>
    </form>
</div>