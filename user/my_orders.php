<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

/* ==========================
   Cancel Pending Order
========================== */
if (isset($_GET['cancel'])) {
    $order_id = (int) $_GET['cancel'];

    $stmt = $pdo->prepare("
        UPDATE orders 
        SET order_status = 'cancelled' 
        WHERE id = ? 
        AND user_id = ? 
        AND order_status = 'pending'
    ");

    $stmt->execute([$order_id, $user_id]);

    header('Location: my_orders.php?msg=cancelled');
    exit;
}

/* ==========================
   Filter Orders
========================== */
$status_filter = $_GET['status'] ?? '';

$query = "
    SELECT o.*, f.food_name, f.image
    FROM orders o
    JOIN foods f ON o.food_id = f.id
    WHERE o.user_id = ?
";

$params = [$user_id];

if ($status_filter) {
    $query .= " AND o.order_status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY o.order_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statuses = [
    'pending',
    'preparing',
    'out_for_delivery',
    'delivered',
    'cancelled'
];

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container">
    <h2 class="mt-3">My Orders</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'cancelled'): ?>
        <div class="alert alert-success">
            Order cancelled successfully.
        </div>
    <?php endif; ?>

    <!-- Filter -->
    <form method="GET" class="row g-3 mb-3">
        <div class="col-auto">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>

                <?php foreach ($statuses as $s): ?>
                    <option value="<?= $s ?>"
                        <?= ($status_filter === $s) ? 'selected' : '' ?>>
                        <?= ucfirst(str_replace('_', ' ', $s)) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>

            <a href="my_orders.php" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

    <!-- Orders Table -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Food</th>
                    <th>Image</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($orders) > 0): ?>

                    <?php foreach ($orders as $o): ?>

                        <tr>
                            <td>#<?= $o['id'] ?></td>

                            <td>
                                <?= htmlspecialchars($o['food_name']) ?>
                            </td>

                            <td>
                                <img
                                    src="../assets/uploads/food/<?= htmlspecialchars($o['image']) ?>"
                                    alt="Food"
                                    width="50"
                                    height="50"
                                    style="object-fit:cover;"
                                    class="rounded">
                            </td>

                            <td><?= $o['quantity'] ?></td>

                            <td>
                                ₹<?= number_format($o['total_price'], 2) ?>
                            </td>

                            <td>
                                <?php
                                $badge = 'secondary';

                                switch ($o['order_status']) {
                                    case 'pending':
                                        $badge = 'warning';
                                        break;

                                    case 'preparing':
                                        $badge = 'info';
                                        break;

                                    case 'out_for_delivery':
                                        $badge = 'primary';
                                        break;

                                    case 'delivered':
                                        $badge = 'success';
                                        break;

                                    case 'cancelled':
                                        $badge = 'danger';
                                        break;
                                }
                                ?>

                                <span class="badge bg-<?= $badge ?>">
                                    <?= ucfirst(str_replace('_', ' ', $o['order_status'])) ?>
                                </span>
                            </td>

                            <td>
                                <?= date('d M Y, h:i A', strtotime($o['order_date'])) ?>
                            </td>

                            <td>
                                <?php if ($o['order_status'] === 'pending'): ?>

                                    <a href="?cancel=<?= $o['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to cancel this order?')">
                                        Cancel
                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">N/A</span>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            No orders found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>