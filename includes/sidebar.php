<?php
// includes/sidebar.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'customer';
?>

<div class="sidebar">

```
<h5 class="mb-4 text-center">
    <i class="fas fa-utensils"></i>
    SmartOrder
</h5>

<ul class="nav flex-column">

    <?php if ($role === 'admin'): ?>

        <li class="nav-item">
            <a class="nav-link <?= ($current_page === 'dashboard.php') ? 'active' : '' ?>"
               href="../admin/dashboard.php">
                <i class="fas fa-chart-pie me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= ($current_page === 'users.php') ? 'active' : '' ?>"
               href="../admin/users.php">
                <i class="fas fa-users me-2"></i>
                Users
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= in_array($current_page, ['foods.php','add_food.php','edit_food.php']) ? 'active' : '' ?>"
               href="../admin/foods.php">
                <i class="fas fa-utensils me-2"></i>
                Foods
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= ($current_page === 'orders.php') ? 'active' : '' ?>"
               href="../admin/orders.php">
                <i class="fas fa-truck me-2"></i>
                Orders
            </a>
        </li>

    <?php else: ?>

        <li class="nav-item">
            <a class="nav-link <?= ($current_page === 'dashboard.php') ? 'active' : '' ?>"
               href="../user/dashboard.php">
                <i class="fas fa-home me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= in_array($current_page, ['menu.php','place_order.php','food_detail.php']) ? 'active' : '' ?>"
               href="../user/menu.php">
                <i class="fas fa-list-ul me-2"></i>
                Menu
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= ($current_page === 'my_orders.php') ? 'active' : '' ?>"
               href="../user/my_orders.php">
                <i class="fas fa-shopping-bag me-2"></i>
                My Orders
            </a>
        </li>

    <?php endif; ?>

    <li class="nav-item">
        <a class="nav-link <?= ($current_page === 'profile.php') ? 'active' : '' ?>"
           href="../profile/profile.php">
            <i class="fas fa-user-cog me-2"></i>
            Profile
        </a>
    </li>

    <li class="nav-item mt-4">
        <a class="nav-link text-danger"
           href="../auth/logout.php"
           onclick="return confirm('Are you sure you want to logout?')">
            <i class="fas fa-sign-out-alt me-2"></i>
            Logout
        </a>
    </li>

</ul>
```

</div>
