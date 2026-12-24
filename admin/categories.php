<?php
require '../config/database.php';
$error = '';
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$editCategory = ['name' => ''];
if ($editId) {
    $s = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $s->execute([$editId]);
    $editCategory = $s->fetch() ?: ['name' => ''];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_category'])) {
        $name = trim($_POST['name'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        if ($name === '') $error = 'Category name is required.';
        else {
            try {
                if ($id) {
                    $s = $pdo->prepare("UPDATE categories SET name=? WHERE id=?");
                    $s->execute([$name, $id]);
                } else {
                    $s = $pdo->prepare("INSERT INTO categories(name) VALUES(?)");
                    $s->execute([$name]);
                }
                header('Location: categories.php?saved=1');
                exit;
            } catch (PDOException $e) {
                $error = 'This category name already exists.';
            }
        }
    }
    if (isset($_POST['delete_id'])) {
        $s = $pdo->prepare("DELETE FROM categories WHERE id=?");
        $s->execute([(int)$_POST['delete_id']]);
        header('Location: categories.php?deleted=1');
        exit;
    }
}
$pageTitle = 'Manage Categories';
require '_layout_top.php';
$rows = $pdo->query("SELECT c.*,COUNT(p.id) recipe_count FROM categories c LEFT JOIN posts p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Category saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Category deleted.</div><?php endif; ?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card">
            <h5 class="fw-bold mb-3"><?= $editId ? 'Edit Category' : 'Add Category' ?></h5>
            <form method="post"><input type="hidden" name="id" value="<?= $editId ?>"><label class="form-label">Category name</label><input class="form-control mb-3" name="name" value="<?= e($editCategory['name']) ?>" required placeholder="e.g. Breakfast"><button class="btn btn-orange" name="save_category">Save Category</button><?php if ($editId): ?><a href="categories.php" class="btn btn-light">Cancel</a><?php endif; ?></form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card">
            <h5 class="fw-bold mb-3">All Categories</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Recipes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($rows as $r): ?><tr>
                                <td class="fw-semibold"><?= e($r['name']) ?></td>
                                <td><?= (int)$r['recipe_count'] ?></td>
                                <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="categories.php?edit=<?= (int)$r['id'] ?>">Edit</a>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this category? Its recipes will also be deleted.')"><input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                                </td>
                            </tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require '_layout_bottom.php'; ?>