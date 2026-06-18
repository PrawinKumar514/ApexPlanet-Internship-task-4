<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Optionally delete image file
    $stmt = $pdo->prepare("SELECT image FROM foods WHERE id=?");
    $stmt->execute([$id]);
    $food = $stmt->fetch();
    if ($food && $food['image'] !== 'default_food.png') {
        @unlink("../assets/uploads/food/" . $food['image']);
    }
    $stmt = $pdo->prepare("DELETE FROM foods WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: foods.php?msg=deleted');
    exit;
}

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$query = "SELECT * FROM foods WHERE 1=1";
$params = [];
if ($search) {
    $query .= " AND food_name LIKE ?";
    $params[] = "%$search%";
}
if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}
$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$categories = ['Pizza','Burger','Drinks','Desserts','South Indian','North Indian'];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <h2 class="mt-3">Manage Foods</h2>
            <div class="d-flex justify-content-between mb-3 flex-wrap">
                <form method="GET" class="d-flex flex-wrap">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search food..." value="<?= htmlspecialchars($search) ?>">
                    <select name="category" class="form-select me-2">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-outline-primary me-2" type="submit"><i class="fas fa-search"></i></button>
                    <a href="foods.php" class="btn btn-outline-secondary">Reset</a>
                </form>
                <a href="add_food.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Food</a>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success">Food deleted successfully.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($foods as $f): ?>
                        <tr>
                            <td><?= $f['id'] ?></td>
                            <td><img src="../assets/uploads/food/<?= htmlspecialchars($f['image']) ?>" alt="<?= htmlspecialchars($f['food_name']) ?>" width="50" height="50" style="object-fit:cover;"></td>
                            <td><?= htmlspecialchars($f['food_name']) ?></td>
                            <td><?= htmlspecialchars($f['category']) ?></td>
                            <td>₹<?= number_format($f['price'], 2) ?></td>
                            <td><span class="badge bg-<?= $f['status'] === 'available' ? 'success' : 'secondary' ?>"><?= $f['status'] ?></span></td>
                            <td>
                                <a href="edit_food.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $f['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this food?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($foods) === 0): ?>
                        <tr><td colspan="7" class="text-center">No foods found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>