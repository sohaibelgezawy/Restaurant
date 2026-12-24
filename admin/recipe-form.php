<?php
require '../config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$editing = $id > 0;
$errors = [];
$recipe = ['title' => '', 'category_id' => '', 'description' => '', 'ingredients' => '', 'instructions' => '', 'image' => '', 'cooking_time' => 30, 'status' => 'published'];
if ($editing) {
    $s = $pdo->prepare("SELECT * FROM posts WHERE id=?");
    $s->execute([$id]);
    $found = $s->fetch();
    if (!$found) {
        header('Location: recipes.php');
        exit;
    }
    $recipe = $found;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['title', 'category_id', 'description', 'ingredients', 'instructions', 'image', 'cooking_time', 'status'] as $key) {
        $recipe[$key] = trim($_POST[$key] ?? '');
    }
    if ($recipe['title'] === '') $errors[] = 'Title is required.';
    if (!filter_var($recipe['category_id'], FILTER_VALIDATE_INT)) $errors[] = 'Please select a category.';
    if (!in_array($recipe['status'], ['published', 'draft'], true)) $errors[] = 'Invalid status.';
    if (!filter_var($recipe['cooking_time'], FILTER_VALIDATE_INT) || (int)$recipe['cooking_time'] < 1) $errors[] = 'Cooking time must be a positive number.';
    if (!$errors) {
        $values = [$recipe['category_id'], $recipe['title'], $recipe['description'], $recipe['ingredients'], $recipe['instructions'], $recipe['image'], (int)$recipe['cooking_time'], $recipe['status']];
        if ($editing) {
            $values[] = $id;
            $sql = "UPDATE posts SET category_id=?,title=?,description=?,ingredients=?,instructions=?,image=?,cooking_time=?,status=? WHERE id=?";
        } else {
            $sql = "INSERT INTO posts(category_id,title,description,ingredients,instructions,image,cooking_time,status) VALUES(?,?,?,?,?,?,?,?)";
        }
        $s = $pdo->prepare($sql);
        $s->execute($values);
        header('Location: recipes.php?saved=1');
        exit;
    }
}
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = $editing ? 'Edit Recipe' : 'Add Recipe';
require '_layout_top.php';
?>
<div class="admin-card">
    <form method="post">
        <div class="row g-3">
            <?php if ($errors): ?><div class="col-12">
                    <div class="alert alert-danger"><?php foreach ($errors as $error) echo e($error) . '<br>'; ?></div>
                </div><?php endif; ?>
            <div class="col-md-8"><label class="form-label">Recipe title</label><input class="form-control" name="title" value="<?= e($recipe['title']) ?>" required></div>
            <div class="col-md-4"><label class="form-label">Category</label><select class="form-select" name="category_id" required>
                    <option value="">Choose category</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$recipe['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-12"><label class="form-label">Short description</label><textarea class="form-control" rows="2" name="description"><?= e($recipe['description']) ?></textarea></div>
            <div class="col-12"><label class="form-label">Ingredients</label><textarea class="form-control" rows="4" name="ingredients" placeholder="Write each ingredient on a new line"><?= e($recipe['ingredients']) ?></textarea></div>
            <div class="col-12"><label class="form-label">Preparation instructions</label><textarea class="form-control" rows="5" name="instructions"><?= e($recipe['instructions']) ?></textarea></div>
            <div class="col-md-8"><label class="form-label">Image URL</label><input class="form-control" type="url" name="image" value="<?= e($recipe['image']) ?>" placeholder="https://example.com/image.jpg"></div>
            <div class="col-md-2"><label class="form-label">Time (min)</label><input class="form-control" type="number" min="1" name="cooking_time" value="<?= e($recipe['cooking_time']) ?>"></div>
            <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status">
                    <option value="published" <?= $recipe['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $recipe['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-orange">Save Recipe</button><a href="recipes.php" class="btn btn-light">Cancel</a></div>
        </div>
    </form>
</div>
<?php require '_layout_bottom.php'; ?>