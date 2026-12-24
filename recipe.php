<?php
require 'config/helpers.php'; 
require 'config/database.php';
$id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$stmt=$pdo->prepare("SELECT p.*,c.name category_name FROM posts p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.status='published'");
$stmt->execute([$id ?: 0]); $recipe=$stmt->fetch();
if(!$recipe){http_response_code(404);$pageTitle='Recipe not found';require 'includes/header.php';echo '<div class="container py-5"><h2>Recipe not found</h2><a href="index.php">Back home</a></div>';require 'includes/footer.php';exit;}
$pageTitle=$recipe['title']; require 'includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="category-pill"><?= e($recipe['category_name'] ?? 'Recipe') ?></span><h1 class="display-5 fw-bold mt-3"><?= e($recipe['title']) ?></h1><p class="text-secondary mb-0">⏱ <?= (int)$recipe['cooking_time'] ?> minutes</p></div></section>
<div class="container section-space"><div class="row g-5"><div class="col-lg-7"><img class="detail-image" src="<?= e($recipe['image'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1000&q=80') ?>" alt="<?= e($recipe['title']) ?>"><div class="mt-4"><h3>About this recipe</h3><p class="text-secondary"><?= nl2br(e($recipe['description'])) ?></p></div></div>
<div class="col-lg-5"><div class="content-panel mb-4"><h3>Ingredients</h3><div class="text-secondary"><?= nl2br(e($recipe['ingredients'])) ?></div></div><div class="content-panel"><h3>Preparation</h3><div class="text-secondary"><?= nl2br(e($recipe['instructions'])) ?></div></div></div></div></div>
<?php require 'includes/footer.php'; ?>
