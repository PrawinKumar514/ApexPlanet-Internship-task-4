<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        if (empty($full_name) || empty($email)) {
            $error = 'Name and email are required.';
        } else {
            // Check email uniqueness (except self)
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error = 'Email already taken.';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->execute([$full_name, $email, $user_id]);
                $_SESSION['full_name'] = $full_name;
                $success = 'Profile updated.';
                // Refresh user data
                $user['full_name'] = $full_name;
                $user['email'] = $email;
            }
        }
    }

    // Change password
    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];
        if (empty($current) || empty($new) || empty($confirm)) {
            $error = 'All password fields are required.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } elseif (strlen($new) < 6) {
            $error = 'New password must be at least 6 characters.';
        } else {
            // Verify current password
            if (!password_verify($current, $user['password'])) {
                $error = 'Current password is incorrect.';
            } else {
                $hashed = password_hash($new, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed, $user_id]);
                $success = 'Password updated successfully.';
            }
        }
    }

    // Upload profile image
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($ext), $allowed)) {
            $new_name = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['profile_image']['tmp_name'], "../assets/uploads/profile/$new_name");
            // Delete old if not default
            if ($user['profile_image'] !== 'default.png') {
                @unlink("../assets/uploads/profile/" . $user['profile_image']);
            }
            $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
            $stmt->execute([$new_name, $user_id]);
            $_SESSION['profile_image'] = $new_name;
            $user['profile_image'] = $new_name;
            $success = 'Profile image updated.';
        } else {
            $error = 'Invalid image format.';
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container">
    <h2 class="mt-3">My Profile</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 text-center">
            <img src="../assets/uploads/profile/<?= htmlspecialchars($user['profile_image']) ?>" class="rounded-circle img-fluid" style="width:150px; height:150px; object-fit:cover;">
            <form method="POST" enctype="multipart/form-data" class="mt-2">
                <input type="file" name="profile_image" class="form-control" accept="image/*">
                <button type="submit" class="btn btn-sm btn-primary mt-2">Upload Image</button>
            </form>
        </div>
        <div class="col-md-8">
            <form method="POST">
                <h4>Update Profile</h4>
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
            </form>

            <hr>
            <form method="POST">
                <h4>Change Password</h4>
                <div class="mb-3">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" name="change_password" class="btn btn-warning">Change Password</button>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>