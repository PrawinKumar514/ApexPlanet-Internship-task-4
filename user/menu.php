<?php
session_start();
require_once '../config/database.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? 0;
$max_price = $_GET['max_price'] ?? 1000;

$query = "SELECT * FROM foods WHERE status = 'available'";
$params = [];
if ($search) {
    $query .= " AND food_name LIKE ?";
    $params[] = "%$search%";
}
if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}
if ($min_price) {
    $query .= " AND price >= ?";
    $params[] = (float)$min_price;
}
if ($max_price) {
    $query .= " AND price <= ?";
    $params[] = (float)$max_price;
}
$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = ['Pizza','Burger','Drinks','Desserts','South Indian','North Indian'];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container">
    <h2 class="mt-3">Food Menu</h2>
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search food..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-2">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="min_price" class="form-control" placeholder="Min $" value="<?= htmlspecialchars($min_price) ?>">
        </div>
        <div class="col-md-2">
            <input type="number" name="max_price" class="form-control" placeholder="Max $" value="<?= htmlspecialchars($max_price) ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Apply</button>
            <a href="menu.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="row">
        <?php foreach($foods as $f): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="../assets/uploads/food/<?= htmlspecialchars($f['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($f['food_name']) ?>" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($f['food_name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars(substr($f['description'], 0, 100)) ?></p>
                    <p class="card-text"><strong>₹<?= number_format($f['price'], 2) ?></strong></p>
                    <span class="badge bg-secondary"><?= htmlspecialchars($f['category']) ?></span>
                    <a href="place_order.php?food_id=<?= $f['id'] ?>" class="btn btn-sm btn-success mt-2"><i class="fas fa-cart-plus"></i> Order</a>
                    <a href="food_detail.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-info mt-2">Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if(count($foods) === 0): ?>
        <div class="col-12"><p class="text-center">No foods available.</p></div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>