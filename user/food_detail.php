<?php
session_start();
require_once '../config/database.php';

$food_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($food_id <= 0) {
    header('Location: menu.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ? AND status = 'available'");
$stmt->execute([$food_id]);
$food = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$food) {
    header('Location: menu.php');
    exit;
}

$image = !empty($food['image'])
    ? "../assets/uploads/food/" . $food['image']
    : "../assets/uploads/food/default_food.png";

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">

```
<div class="card shadow border-0">
    <div class="row g-0">

        <div class="col-md-5">
            <img
                src="<?= htmlspecialchars($image) ?>"
                class="img-fluid rounded-start w-100"
                alt="<?= htmlspecialchars($food['food_name']) ?>"
                style="height:100%; object-fit:cover;">
        </div>

        <div class="col-md-7">
            <div class="card-body">

                <h2 class="card-title">
                    <?= htmlspecialchars($food['food_name']) ?>
                </h2>

                <span class="badge bg-secondary mb-2">
                    <?= htmlspecialchars($food['category']) ?>
                </span>

                <p class="card-text mt-3">
                    <?= nl2br(htmlspecialchars($food['description'])) ?>
                </p>

                <h3 class="text-primary mb-3">
                    $<?= number_format($food['price'], 2) ?>
                </h3>

                <p>
                    Status:
                    <span class="badge bg-success">
                        Available
                    </span>
                </p>

                <?php if (!empty($food['created_at'])): ?>
                    <p class="text-muted">
                        Added on:
                        <?= date('d M Y', strtotime($food['created_at'])) ?>
                    </p>
                <?php endif; ?>

                <div class="mt-4">

                    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer'): ?>

                        <a href="place_order.php?food_id=<?= $food['id'] ?>"
                           class="btn btn-success btn-lg me-2">
                            <i class="fas fa-cart-plus"></i>
                            Order Now
                        </a>

                    <?php else: ?>

                        <a href="../auth/login.php"
                           class="btn btn-primary btn-lg me-2">
                            Login to Order
                        </a>

                    <?php endif; ?>

                    <a href="menu.php"
                       class="btn btn-secondary btn-lg">
                        Back to Menu
                    </a>

                </div>

            </div>
        </div>

    </div>
</div>
```

</div>

<?php include '../includes/footer.php'; ?>
