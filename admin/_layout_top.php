<?php require_once __DIR__ . '/../config/helpers.php';
admin_required(); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle ?? 'Admin') ?> | Tasty Recipes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="admin-body">
    <div class="d-flex admin-layout">
        <aside class="admin-sidebar"><a class="text-white fs-5 fw-bold mb-4" href="index.php">🍊 Tasty Admin</a><a href="index.php">▦ Dashboard</a><a href="recipes.php">▤ Manage Recipes</a><a href="categories.php">▧ Categories</a><a href="../index.php" target="_blank">↗ View Website</a><a href="logout.php">⇥ Logout</a></aside>
        <main class="admin-main">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <div class="text-secondary small">ADMINISTRATION</div>
                    <h2 class="fw-bold mb-0"><?= e($pageTitle ?? 'Dashboard') ?></h2>
                </div><span class="badge text-bg-light p-2">👤 <?= e($_SESSION['admin_username'] ?? 'Admin') ?></span>
            </div>