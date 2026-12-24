<?php
require 'config/helpers.php'; require 'config/database.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT) ?: 0;
$s=$pdo->prepare("SELECT * FROM categories WHERE id=?");$s->execute([$id]);$category=$s->fetch();
$pageTitle=$category?$category['name']:'Category';require 'includes/header.php';
if(!$category){echo '<div class="container py-5"><h2>Category not found</h2></div>';require 'includes/footer.php';exit;}
$s=$pdo->prepare("SELECT p.*,c.name category_name FROM posts p LEFT JOIN categories c ON c.id=p.category_id WHERE p.category_id=? AND p.status='published' ORDER BY p.created_at DESC");$s->execute([$id]);$recipes=$s->fetchAll();
?>
<section class="page-banner">
    <div class="container">
        <div class="section-kicker">Browse category</div>
        <h1 class="display-5 fw-bold"><?= e($category['name']) ?></h1>
    </div>
</section>
<div class="container section-space">
    <div class="row g-4"><?php foreach($recipes as $r): ?><div class="col-md-6 col-lg-4">
            <div class="card recipe-card"><img src="<?= e($r['image']) ?>" alt="<?= e($r['title']) ?>">
                <div class="card-body">
                    <h5><?= e($r['title']) ?></h5>
                    <p class="text-secondary"><?= e(mb_strimwidth($r['description'],0,90,'...')) ?></p><a
                        class="text-orange fw-bold text-decoration-none" href="recipe.php?id=<?= (int)$r['id'] ?>">View
                        recipe →</a>
                </div>
            </div>
        </div><?php endforeach; ?><?php if(!$recipes): ?><p class="text-secondary">No recipes in this category yet.</p>
        <?php endif; ?></div>
</div>
<?php require 'includes/footer.php'; ?>