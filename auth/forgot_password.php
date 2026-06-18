<?php
// Simple UI placeholder
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 40px; border-radius: 20px; max-width: 400px; width: 100%; }
        .card h2, .card label { color: white; }
        .card .form-control { background: rgba(255,255,255,0.2); border: none; color: white; }
        .card .btn-primary { background: #6c63ff; border: none; width: 100%; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Reset Password</h2>
        <p class="text-white">Enter your email to receive a reset link (demo only).</p>
        <form>
            <div class="mb-3">
                <input type="email" class="form-control" placeholder="Email" required>
            </div>
            <button type="submit" class="btn btn-primary">Send Reset Link</button>
        </form>
        <p class="text-center mt-3"><a href="login.php" class="text-white">Back to Login</a></p>
    </div>
</body>
</html>