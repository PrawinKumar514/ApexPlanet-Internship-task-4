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

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'customer';

    if (empty($full_name) || empty($email) || empty($password)) {

        $error = 'All fields are required.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (strlen($password) < 8) {

        $error = 'Password must be at least 8 characters long.';

    } else {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $error = 'Email already exists.';

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users
                (full_name, email, password, role)
                VALUES (?, ?, ?, ?)
            ");

            if ($stmt->execute([
                $full_name,
                $email,
                $hashedPassword,
                $role
            ])) {

                $success = 'User added successfully.';

                $full_name = '';
                $email = '';
                $role = 'customer';

            } else {

                $error = 'Failed to create user.';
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
            <i class="fas fa-user-plus"></i>
            Add New User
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

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            value="<?= htmlspecialchars($full_name ?? '') ?>"
                            required
                            autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Email Address *
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($email ?? '') ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Password *
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            minlength="8"
                            required>

                        <small class="text-muted">
                            Minimum 8 characters.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            User Role
                        </label>

                        <select
                            name="role"
                            class="form-select">

                            <option value="customer"
                                <?= (isset($role) && $role === 'customer') ? 'selected' : '' ?>>
                                Customer
                            </option>

                            <option value="admin"
                                <?= (isset($role) && $role === 'admin') ? 'selected' : '' ?>>
                                Admin
                            </option>

                        </select>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-user-plus"></i>
                        Add User
                    </button>

                    <a
                        href="users.php"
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
