<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

// Update status
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['order_status'];
    $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->execute([$new_status, $order_id]);
    header('Location: orders.php?msg=updated');
    exit;
}

// Search/filter
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$query = "SELECT o.*, u.full_name, f.food_name FROM orders o 
          JOIN users u ON o.user_id = u.id 
          JOIN foods f ON o.food_id = f.id 
          WHERE 1=1";
$params = [];
if ($search) {
    $query .= " AND (u.full_name LIKE ? OR f.food_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($status_filter) {
    $query .= " AND o.order_status = ?";
    $params[] = $status_filter;
}
$query .= " ORDER BY o.order_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statuses = ['pending','preparing','out_for_delivery','delivered','cancelled'];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <h2 class="mt-3">Manage Orders</h2>
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success">Order status updated.</div>
            <?php endif; ?>
            <form method="GET" class="d-flex flex-wrap mb-3">
                <input type="text" name="search" class="form-control me-2" placeholder="Search by user or food..." value="<?= htmlspecialchars($search) ?>">
                <select name="status" class="form-select me-2">
                    <option value="">All Statuses</option>
                    <?php foreach($statuses as $s): ?>
                        <option value="<?= $s ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Food</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['full_name']) ?></td>
                            <td><?= htmlspecialchars($o['food_name']) ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td>₹<?= number_format($o['total_price'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $o['order_status'] === 'delivered' ? 'success' : 
                                    ($o['order_status'] === 'cancelled' ? 'danger' : 
                                    ($o['order_status'] === 'pending' ? 'warning' : 'info')) 
                                ?>">
                                    <?= ucfirst(str_replace('_', ' ', $o['order_status'])) ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d H:i', strtotime($o['order_date'])) ?></td>
                            <td>
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <select name="order_status" class="form-select form-select-sm me-1">
                                        <?php foreach($statuses as $s): ?>
                                            <option value="<?= $s ?>" <?= $o['order_status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($orders) === 0): ?>
                        <tr><td colspan="8" class="text-center">No orders found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>