<?php
require '../config/database.php';
$pageTitle = 'Dashboard';
require '_layout_top.php';
$recipes = (int)$pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$categories = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$published = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$latest = $pdo->query("SELECT p.id,p.title,p.status,p.created_at,c.name category_name FROM posts p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC LIMIT 5")->fetchAll();
?>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-secondary">Total Recipes</div>
            <div class="stat-number"><?= $recipes ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-secondary">Categories</div>
            <div class="stat-number"><?= $categories ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-secondary">Published</div>
            <div class="stat-number"><?= $published ?></div>
        </div>
    </div>
</div>
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Recent Recipes</h5><a href="recipe-form.php" class="btn btn-orange btn-sm">+ Add Recipe</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody><?php foreach ($latest as $r): ?><tr>
                        <td><?= e($r['title']) ?></td>
                        <td><?= e($r['category_name'] ?? '—') ?></td>
                        <td><span class="badge text-bg-<?= $r['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($r['status']) ?></span></td>
                        <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
                    </tr><?php endforeach; ?><?php if (!$latest): ?><tr>
                        <td colspan="4" class="text-secondary">No recipes added yet.</td>
                    </tr><?php endif; ?></tbody>
        </table>
    </div>
</div>
<?php require '_layout_bottom.php'; ?>