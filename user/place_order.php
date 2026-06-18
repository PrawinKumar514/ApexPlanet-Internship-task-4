<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

$food_id = (int)$_GET['food_id'] ?? 0;
$food = null;
if ($food_id) {
    $stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ? AND status = 'available'");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch(PDO::FETCH_ASSOC);
}
if (!$food) {
    header('Location: menu.php');
    exit;
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = (int)$_POST['quantity'];
    if ($quantity < 1) {
        $error = 'Quantity must be at least 1.';
    } else {
        $total_price = $food['price'] * $quantity;
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, food_id, quantity, total_price) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $food_id, $quantity, $total_price])) {
            $success = 'Order placed successfully!';
        } else {
            $error = 'Failed to place order.';
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container">
    <h2 class="mt-3">Place Order</h2>
    <div class="card p-4">
        <div class="row">
            <div class="col-md-4">
                <img src="../assets/uploads/food/<?= htmlspecialchars($food['image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($food['food_name']) ?>">
            </div>
            <div class="col-md-8">
                <h3><?= htmlspecialchars($food['food_name']) ?></h3>
                <p><?= htmlspecialchars($food['description']) ?></p>
                <p><strong>Price: ₹<?= number_format($food['price'], 2) ?></strong></p>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?> <a href="my_orders.php">View Orders</a></div>
                <?php else: ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:100px;">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Confirm Order</button>
                        <a href="menu.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>