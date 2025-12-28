<?php 
include '../includes/header.php';
require_once '../Classes/Database.php';

// Fetch featured products from database
$database = Database::getInstance();
$pdo = $database->getConnection();

// Get 3 latest products (since there's no image column, we'll use placeholders)
$stmt = $pdo->prepare("SELECT product_id, product_name, description, price, category_id FROM products ORDER BY created_at DESC LIMIT 3");
$stmt->execute();
$featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories (assuming you have a 'categories' table)
$stmt = $pdo->prepare("SELECT category_id, category_name as name FROM categories LIMIT 4");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Testimonials (static for now)
$testimonials = [
    ['text' => '"Fast shipping and great quality. Will shop here again!"', 'author' => 'John D.'],
    ['text' => '"Amazing deals and excellent customer service."', 'author' => 'Sarah M.'],
    ['text' => '"Easy to navigate and secure checkout process."', 'author' => 'Mike L.']
];
?>

<!-- Hero Section -->
<section class="bg-primary text-white py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h1 class="display-4 fw-bold">Shop the Latest Trends</h1>
        <p class="lead">Discover amazing products at unbeatable prices. Free shipping on orders over $50!</p>
        <a href="index.php" class="btn btn-light btn-lg">Shop Now</a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="assets/images/hero_banner.png" alt="Hero Banner" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>
</section>

<!-- Promo Banner -->
<section class="py-4 bg-warning">
  <div class="container text-center">
    <h4 class="mb-0"><i class="fas fa-gift"></i> Limited Time Offer: 20% Off All Electronics!</h4>
  </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Featured Products</h2>
    <div class="row">
      <?php if (empty($featuredProducts)): ?>
        <div class="col-12 text-center">
          <p class="lead">No products available at the moment.</p>
        </div>
      <?php else: ?>
        <?php foreach ($featuredProducts as $product): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
              <!-- Placeholder image since there's no image column in your table -->
              <img src="assets/images/default_product.jpg" 
                   class="card-img-top" 
                   alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                   style="height: 200px; object-fit: cover;">
              
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                <p class="text-muted"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . (strlen($product['description']) > 50 ? '...' : ''); ?></p>
                <div class="mt-auto">
                  <p class="card-text text-success fs-5 fw-bold">$<?php echo number_format($product['price'], 2); ?></p>
                  <a href="product_details.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary w-100">View Details</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Discount Section -->
<section class="py-5">
  <div class="container">
    <div class="bg-danger text-white p-5 rounded text-center">
      <h2 class="display-5 fw-bold">Flash Sale!</h2>
      <p class="lead">Up to 50% off on selected items. Limited time only.</p>
      <a href="index.php" class="btn btn-light btn-lg">Shop Deals</a>
    </div>
  </div>
</section>

<!-- Categories -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Shop by Category</h2>
    <div class="row text-center">
      <?php if (empty($categories)): ?>
        <div class="col-12 text-center">
          <p class="lead">No categories available at the moment.</p>
        </div>
      <?php else: ?>
        <?php foreach ($categories as $category): ?>
          <div class="col-md-3 mb-3">
            <a href="category_products.php?id=<?php echo $category['category_id']; ?>" class="text-decoration-none">
              <div class="card border-0">
                <!-- Placeholder image for categories -->
                <img src="assets/images/default_category.jpg" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($category['name']); ?>" 
                     style="height: 150px; object-fit: cover;">
                
                <div class="card-body">
                  <h5 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h5>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">What Our Customers Say</h2>
    <div class="row">
      <?php foreach ($testimonials as $testimonial): ?>
        <div class="col-md-4">
          <div class="card h-100">
            <div class="card-body">
              <p class="card-text"><?php echo htmlspecialchars($testimonial['text']); ?></p>
              <small class="text-muted">— <?php echo htmlspecialchars($testimonial['author']); ?></small>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>