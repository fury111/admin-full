<?php
include 'admin_header.php';

// Validate and get product ID
$product_id = $_GET['product_id'] ?? null;
if (!$product_id || !is_numeric($product_id)) {
    die("Invalid product ID.");
}

// Fetch product (optional: for display)
require_once 'AdminProduct.php';
$adminProduct = new AdminProduct();
$product = $adminProduct->getProductById($product_id); // You may need to implement this method
$product_name = $product ? htmlspecialchars($product['product_name']) : 'Unknown Product';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $discount_percent = trim($_POST['discount_percent'] ?? '');

    // Validate input
    if (!is_numeric($discount_percent) || $discount_percent < 0 || $discount_percent > 100) {
        $error = "Discount must be a number between 0 and 100.";
    } else {
        // Save discount (example: update `discount` column in `products` table)
        if ($adminProduct->setDiscount($product_id, (float)$discount_percent)) {
            $success = "Discount applied successfully!";
             header("Location: products.php");
             exit;
        } else {
            $error = "Failed to update discount.";
        }
    }
}
?>

<div class="container-fluid mt-4">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Set Discount for: <?= $product_name ?></h1>
                <a href="products.php" class="btn btn-secondary">← Back to Products</a>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card p-4 shadow-sm">
                <form method="POST">
                    <div class="mb-3">
                        <label for="discount_percent" class="form-label">Discount Percentage (%)</label>
                        <input 
                            type="number" 
                            id="discount_percent" 
                            name="discount_percent" 
                            class="form-control" 
                            min="0" 
                            max="100" 
                            step="0.01"
                            placeholder="e.g. 15.5"
                            required
                        >
                        <div class="form-text">Enter a value between 0 and 100. Example: 15 for 15% off.</div>
                    </div>
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product_id) ?>">
                    <button type="submit" class="btn btn-warning">Apply Discount</button>
                </form>
            </div>
        </main>
    </div>
</div>

<?php include 'admin_footer.php'; ?>