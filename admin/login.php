<?php
require '../config/helpers.php';
require '../config/database.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id,username,password FROM admins WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="login-wrap">
        <div class="login-card"><a href="../index.php" class="text-decoration-none fw-bold text-dark">🍊 Tasty Recipes</a>
            <div class="section-kicker mt-4">Welcome back</div>
            <h2 class="fw-bold mb-2">Admin Login</h2>
            <p class="text-secondary mb-4">Sign in to manage your recipes and categories.</p>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required autocomplete="username"></div>
                <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required autocomplete="current-password"></div><button class="btn btn-orange w-100">Login to Dashboard</button>
            </form><a href="../index.php" class="d-block text-center text-secondary small mt-4">← Back to website</a>
        </div>
    </div>
</body>

</html>