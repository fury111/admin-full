<?php
session_start();
include '../includes/header.php';
require_once '../Classes/Database.php';

// Check if order_id is provided
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Invalid order ID.</div></div>");
}

$order_id = intval($_GET['order_id']);

// Connect to database
$database = Database::getInstance();
$pdo = $database->getConnection();

// Fetch order details
$stmt = $pdo->prepare("
    SELECT 
        order_id,
        total_price,
        status,
        created_at
    FROM orders 
    WHERE order_id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("<div class='container mt-5'><div class='alert alert-warning'>Order #{$order_id} not found.</div></div>");
}

// Format date
$order_date = date('M d, Y \a\t g:i A', strtotime($order['created_at']));

// Determine status badge color
switch (strtolower($order['status'])) {
    case 'pending':
        $status_class = 'bg-warning';
        break;
    case 'delivered':
        $status_class = 'bg-success';
        break;
    case 'cancelled':
        $status_class = 'bg-danger';
        break;
    default:
        $status_class = 'bg-secondary';
}
?>

<div class="container mt-5 mb-5">
    <div class="text-center mb-4">
        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
        <h1 class="display-5 fw-bold text-success mt-3">Order Confirmed!</h1>
        <p class="lead">Thank you for your purchase. Your order details are below.</p>
    </div>

    <!-- Order Summary Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-receipt me-2"></i>Order #<?php echo $order['order_id']; ?>
                <span class="float-end">
                    <span class="badge <?php echo $status_class; ?> status-badge">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </span>
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Order Date:</h6>
                    <p><?php echo $order_date; ?></p>
                    
                    <h6>Payment Method:</h6>
                    <p><?php echo ucfirst($order['payment_method']); ?></p>
                </div>
                <div class="col-md-6">
                    <h6>Total Amount:</h6>
                    <p class="text-success fs-4 fw-bold">$<?php echo number_format($order['total_price'], 2); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Box -->
    <div class="alert alert-info">
        <h6><i class="fas fa-info-circle me-2"></i>Next Steps</h6>
        <p class="mb-0">
            Your order is now being processed. You will receive an email confirmation shortly. 
            Track your order status in your <a href="my_orders.php" class="alert-link">My Orders</a> section.
        </p>
    </div>

    <!-- Action Buttons -->
    <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
        <a href="index.php" class="btn btn-primary">
            <i class="fas fa-home me-2"></i>Continue Shopping
        </a>
        <a href="my_orders.php" class="btn btn-outline-primary">
            <i class="fas fa-list me-2"></i>View My Orders
        </a>
        <a href="order_details.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-outline-success">
            <i class="fas fa-eye me-2"></i>View Order Details
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>