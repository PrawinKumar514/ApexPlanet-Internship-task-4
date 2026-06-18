<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

// Total counts
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalFoods = $pdo->query("SELECT COUNT(*) FROM foods")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM orders WHERE order_status != 'cancelled'")->fetchColumn();
$revenue = $revenue ?: 0;

// Orders per day (last 7 days)
$stmt = $pdo->query("
    SELECT DATE(order_date) as date, COUNT(*) as count 
    FROM orders 
    WHERE order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(order_date)
    ORDER BY date
");
$ordersPerDay = $stmt->fetchAll(PDO::FETCH_ASSOC);
$dates = array_column($ordersPerDay, 'date');
$counts = array_column($ordersPerDay, 'count');

// Most ordered foods
$stmt = $pdo->query("
    SELECT f.food_name, SUM(o.quantity) as total_ordered 
    FROM orders o 
    JOIN foods f ON o.food_id = f.id 
    GROUP BY o.food_id 
    ORDER BY total_ordered DESC 
    LIMIT 5
");
$mostOrdered = $stmt->fetchAll(PDO::FETCH_ASSOC);
$foodNames = array_column($mostOrdered, 'food_name');
$orderCounts = array_column($mostOrdered, 'total_ordered');

// User growth (last 7 days)
$stmt = $pdo->query("
    SELECT DATE(created_at) as date, COUNT(*) as count 
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date
");
$userGrowth = $stmt->fetchAll(PDO::FETCH_ASSOC);
$userDates = array_column($userGrowth, 'date');
$userCounts = array_column($userGrowth, 'count');

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <h2 class="mt-3">Admin Dashboard</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text display-6"><?= $totalUsers ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Foods</h5>
                            <p class="card-text display-6"><?= $totalFoods ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Orders</h5>
                            <p class="card-text display-6"><?= $totalOrders ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-danger mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Revenue</h5>
                            <p class="card-text display-6">₹<?= number_format($revenue, 2) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Orders Per Day</h5>
                            <canvas id="ordersChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Most Ordered Foods</h5>
                            <canvas id="foodsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>User Growth</h5>
                            <canvas id="userChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Orders chart
const ctx1 = document.getElementById('ordersChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
            label: 'Orders',
            data: <?= json_encode($counts) ?>,
            borderColor: 'rgba(54, 162, 235, 1)',
            fill: false
        }]
    }
});

// Most ordered foods
const ctx2 = document.getElementById('foodsChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: <?= json_encode($foodNames) ?>,
        datasets: [{
            label: 'Quantity Ordered',
            data: <?= json_encode($orderCounts) ?>,
            backgroundColor: 'rgba(255, 99, 132, 0.5)'
        }]
    }
});

// User growth
const ctx3 = document.getElementById('userChart').getContext('2d');
new Chart(ctx3, {
    type: 'line',
    data: {
        labels: <?= json_encode($userDates) ?>,
        datasets: [{
            label: 'New Users',
            data: <?= json_encode($userCounts) ?>,
            borderColor: 'rgba(75, 192, 192, 1)',
            fill: false
        }]
    }
});
</script>
<?php include '../includes/footer.php'; ?>