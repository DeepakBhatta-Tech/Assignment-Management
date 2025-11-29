<?php
require_once 'db.php';
require_once 'session.php';
require_once 'auth.php';

if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role == 'admin')
        header("Location: admin/dashboard.php");
    elseif ($role == 'teacher')
        header("Location: teacher/dashboard.php");
    elseif ($role == 'student')
        header("Location: student/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin')
                header("Location: admin/dashboard.php");
            elseif ($user['role'] == 'teacher')
                header("Location: teacher/dashboard.php");
            elseif ($user['role'] == 'student')
                header("Location: student/dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Assignment Management System</title>
    <link rel="stylesheet" href="index.css">
</head>

<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    <div class="card" style="width: 100%; max-width: 400px;">
        <h2 style="text-align: center; margin-bottom: 1.5rem; color: var(--primary-color);">Welcome Back</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
        </form>

        <div style="text-align: center; margin-top: 1rem; font-size: 0.875rem; color: var(--text-light);">
            <p>Default Admin: admin@example.com / admin123</p>
        </div>
    </div>
</body>

</html>