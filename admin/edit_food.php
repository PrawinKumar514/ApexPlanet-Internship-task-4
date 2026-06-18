<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/database.php';

$food_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($food_id <= 0) {
    header('Location: foods.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ?");
$stmt->execute([$food_id]);
$food = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$food) {
    header('Location: foods.php');
    exit;
}

$error = '';
$success = '';

$categories = [
    'Pizza',
    'Burger',
    'Drinks',
    'Desserts',
    'South Indian',
    'North Indian'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $food_name = trim($_POST['food_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $status = $_POST['status'] ?? 'available';

    if (empty($food_name) || empty($category) || $price <= 0) {

        $error = 'Please fill all required fields correctly.';

    } else {

        $image = $food['image'];

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] === UPLOAD_ERR_OK
        ) {

            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            $ext = strtolower(
                pathinfo(
                    $_FILES['image']['name'],
                    PATHINFO_EXTENSION
                )
            );

            if (!in_array($ext, $allowed)) {

                $error = 'Only JPG, JPEG, PNG and GIF images are allowed.';

            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {

                $error = 'Image size must be less than 2MB.';

            } else {

                $newImage = uniqid('food_') . '.' . $ext;

                if (
                    move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        "../assets/uploads/food/$newImage"
                    )
                ) {

                    if (
                        $food['image'] !== 'default_food.png' &&
                        file_exists("../assets/uploads/food/" . $food['image'])
                    ) {
                        unlink("../assets/uploads/food/" . $food['image']);
                    }

                    $image = $newImage;
                }
            }
        }

        if (!$error) {

            $stmt = $pdo->prepare("
                UPDATE foods
                SET
                    food_name = ?,
                    description = ?,
                    category = ?,
                    price = ?,
                    image = ?,
                    status = ?
                WHERE id = ?
            ");

            if ($stmt->execute([
                $food_name,
                $description,
                $category,
                $price,
                $image,
                $status,
                $food_id
            ])) {

                $success = 'Food updated successfully.';

                $stmt = $pdo->prepare(
                    "SELECT * FROM foods WHERE id = ?"
                );

                $stmt->execute([$food_id]);
                $food = $stmt->fetch(PDO::FETCH_ASSOC);

            } else {

                $error = 'Failed to update food.';
            }
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container-fluid">

```
<div class="row">

    <div class="col-md-3">
        <?php include '../includes/sidebar.php'; ?>
    </div>

    <div class="col-md-9">

        <h2 class="mt-3 mb-4">
            <i class="fas fa-edit"></i>
            Edit Food
        </h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">

            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">
                            Food Name *
                        </label>

                        <input
                            type="text"
                            name="food_name"
                            class="form-control"
                            value="<?= htmlspecialchars($food['food_name']) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control"><?= htmlspecialchars($food['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Category *
                        </label>

                        <select
                            name="category"
                            class="form-select"
                            required>

                            <?php foreach ($categories as $cat): ?>

                                <option
                                    value="<?= $cat ?>"
                                    <?= ($food['category'] === $cat) ? 'selected' : '' ?>>
                                    <?= $cat ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Price ($)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            name="price"
                            class="form-control"
                            value="<?= $food['price'] ?>"
                            required>
                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Current Image
                        </label>

                        <br>

                        <img
                            src="../assets/uploads/food/<?= htmlspecialchars($food['image']) ?>"
                            width="120"
                            class="img-thumbnail mb-3">

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*">

                        <small class="text-muted">
                            Leave empty to keep existing image.
                        </small>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="available"
                                <?= ($food['status'] === 'available') ? 'selected' : '' ?>>
                                Available
                            </option>

                            <option value="unavailable"
                                <?= ($food['status'] === 'unavailable') ? 'selected' : '' ?>>
                                Unavailable
                            </option>

                        </select>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Update Food
                    </button>

                    <a
                        href="foods.php"
                        class="btn btn-secondary">

                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>
```

</div>

<?php include '../includes/footer.php'; ?>
