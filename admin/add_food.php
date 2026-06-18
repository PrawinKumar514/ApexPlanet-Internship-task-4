<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $food_name = trim($_POST['food_name']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $price = (float)$_POST['price'];
    $status = $_POST['status'];

    if (empty($food_name) || empty($category) || $price <= 0) {
        $error = 'Please fill all required fields.';
    } else {
        $image = 'default_food.png';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($ext), $allowed)) {
                $image = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/food/$image");
            } else {
                $error = 'Invalid image format. Use JPG, PNG, GIF.';
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO foods (food_name, description, category, price, image, status) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$food_name, $description, $category, $price, $image, $status])) {
                $success = 'Food added successfully.';
                // Clear form
                $food_name = $description = $category = $price = $status = '';
            } else {
                $error = 'Failed to add food.';
            }
        }
    }
}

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
            <h2 class="mt-3">Add New Food</h2>
            <?php if($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" class="card p-4">
                <div class="mb-3">
                    <label>Food Name *</label>
                    <input type="text" name="food_name" class="form-control" required value="<?= htmlspecialchars($food_name ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($description ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="">Select</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (isset($category) && $category === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Price ($) *</label>
                    <input type="number" step="0.01" name="price" class="form-control" required value="<?= htmlspecialchars($price ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="available" <?= (isset($status) && $status === 'available') ? 'selected' : '' ?>>Available</option>
                        <option value="unavailable" <?= (isset($status) && $status === 'unavailable') ? 'selected' : '' ?>>Unavailable</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Food</button>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>