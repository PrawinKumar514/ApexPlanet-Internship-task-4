<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

// Stats
$totalOrders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$totalOrders->execute([$user_id]);
$totalOrders = $totalOrders->fetchColumn();

$pendingOrders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND order_status = 'pending'");
$pendingOrders->execute([$user_id]);
$pendingOrders = $pendingOrders->fetchColumn();

$completedOrders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND order_status = 'delivered'");
$completedOrders->execute([$user_id]);
$completedOrders = $completedOrders->fetchColumn();

// Recent orders
$stmt = $pdo->prepare("SELECT o.*, f.food_name, f.image FROM orders o JOIN foods f ON o.food_id = f.id WHERE o.user_id = ? ORDER BY o.order_date DESC LIMIT 5");
$stmt->execute([$user_id]);
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <h2 class="mt-3">Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
            <div class="row mt-3">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Orders</h5>
                            <p class="card-text display-6"><?= $totalOrders ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <p class="card-text display-6"><?= $pendingOrders ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Completed</h5>
                            <p class="card-text display-6"><?= $completedOrders ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <h4>Recent Orders</h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Food</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentOrders as $o): ?>
                        <tr>
                            <td><?= htmlspecialchars($o['food_name']) ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td>₹<?= number_format($o['total_price'], 2) ?></td>
                            <td><span class="badge bg-<?= $o['order_status'] === 'delivered' ? 'success' : ($o['order_status'] === 'cancelled' ? 'danger' : 'warning') ?>"><?= ucfirst(str_replace('_', ' ', $o['order_status'])) ?></span></td>
                            <td><?= date('Y-m-d', strtotime($o['order_date'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($recentOrders) === 0): ?>
                        <tr><td colspan="5" class="text-center">No orders yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>