<?php
require '../config/database.php';
$pageTitle = 'Manage Recipes';
require '_layout_top.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
    $stmt->execute([(int)$_POST['delete_id']]);
    header('Location: recipes.php?deleted=1');
    exit;
}
$rows = $pdo->query("SELECT p.*,c.name category_name FROM posts p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC")->fetchAll();
?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Recipe deleted successfully.</div><?php endif; ?>
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold">All Recipes</h5><a href="recipe-form.php" class="btn btn-orange btn-sm">+ Add Recipe</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Recipe</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?><tr>
                        <td class="fw-semibold"><?= e($r['title']) ?></td>
                        <td><?= e($r['category_name'] ?? '—') ?></td>
                        <td><?= e($r['status']) ?></td>
                        <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="recipe-form.php?id=<?= (int)$r['id'] ?>">Edit</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this recipe?')"><input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                    </tr><?php endforeach; ?>
                <?php if (!$rows): ?><tr>
                        <td colspan="4" class="text-secondary">No recipes yet.</td>
                    </tr><?php endif; ?></tbody>
        </table>
    </div>
</div>
<?php require '_layout_bottom.php'; ?>