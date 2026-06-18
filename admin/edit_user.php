<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/database.php';

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id <= 0) {
    header('Location: users.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: users.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'customer';

    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($full_name) || empty($email)) {

        $error = 'Name and email are required.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } else {

        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );

        $stmt->execute([$email, $user_id]);

        if ($stmt->fetch()) {

            $error = 'Email already exists.';

        } else {

            $query = "
                UPDATE users
                SET full_name = ?, email = ?, role = ?
                WHERE id = ?
            ";

            $params = [
                $full_name,
                $email,
                $role,
                $user_id
            ];

            if (!empty($new_password)) {

                if (strlen($new_password) < 8) {

                    $error = 'Password must be at least 8 characters.';

                } elseif ($new_password !== $confirm_password) {

                    $error = 'Passwords do not match.';

                } else {

                    $hashedPassword = password_hash(
                        $new_password,
                        PASSWORD_DEFAULT
                    );

                    $query = "
                        UPDATE users
                        SET full_name = ?,
                            email = ?,
                            role = ?,
                            password = ?
                        WHERE id = ?
                    ";

                    $params = [
                        $full_name,
                        $email,
                        $role,
                        $hashedPassword,
                        $user_id
                    ];
                }
            }

            if (!$error) {

                $stmt = $pdo->prepare($query);

                if ($stmt->execute($params)) {

                    $success = 'User updated successfully.';

                    $stmt = $pdo->prepare(
                        "SELECT * FROM users WHERE id = ?"
                    );

                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                } else {

                    $error = 'Failed to update user.';
                }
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
            <i class="fas fa-user-edit"></i>
            Edit User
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
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            value="<?= htmlspecialchars($user['full_name']) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Role
                        </label>

                        <select
                            name="role"
                            class="form-select">

                            <option value="customer"
                                <?= ($user['role'] === 'customer') ? 'selected' : '' ?>>
                                Customer
                            </option>

                            <option value="admin"
                                <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>
                                Admin
                            </option>

                        </select>
                    </div>

                    <hr>

                    <h5>
                        Change Password
                    </h5>

                    <p class="text-muted">
                        Leave blank to keep the current password.
                    </p>

                    <div class="mb-3">
                        <label class="form-label">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="new_password"
                            class="form-control"
                            minlength="8">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control">
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Update User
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