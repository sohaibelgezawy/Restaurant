<?php
require 'config/helpers.php';
require 'config/database.php';
$pageTitle = 'Fresh ideas for every meal';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$stmt = $pdo->query("SELECT p.*, c.name AS category_name FROM posts p LEFT JOIN categories c ON c.id=p.category_id WHERE p.status='published' ORDER BY p.created_at DESC LIMIT 6");
$recipes = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="eyebrow mb-3">Good food, good mood</div>
            <h1>Make every meal a little more <span class="text-warning">special.</span></h1>
            <p>Find simple, delicious recipes made for real life. Get inspired and bring something wonderful to your table.</p>
            <a href="#recipes" class="btn btn-orange mt-2">Explore recipes</a>
        </div>
    </div>
</section>
<section class="section-space" id="categories">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-kicker">Browse by taste</div>
            <h2 class="display-6 fw-bold">Explore Categories</h2>
            <p class="text-secondary">Find the perfect dish for every craving.</p>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?><div class="col-6 col-md-3"><a class="text-decoration-none text-dark" href="category.php?id=<?= (int)$cat['id'] ?>">
                        <div class="category-box">
                            <div class="fs-2 mb-2">🍽️</div>
                            <h5 class="mb-1"><?= e($cat['name']) ?></h5><small class="text-secondary">Discover recipes</small>
                        </div>
                    </a></div><?php endforeach; ?>
            <?php if (!$categories): ?><p class="text-center text-secondary">No categories yet.</p><?php endif; ?>
        </div>
    </div>
</section>
<section class="section-space bg-light" id="recipes">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="section-kicker">From our kitchen</div>
                <h2 class="display-6 fw-bold mb-0">Latest Recipes</h2>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($recipes as $r): ?><div class="col-md-6 col-lg-4">
                    <article class="card recipe-card">
                        <img src="<?= e($r['image'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=80') ?>" alt="<?= e($r['title']) ?>">
                        <div class="card-body"><span class="category-pill"><?= e($r['category_name'] ?? 'Recipe') ?></span>
                            <h5 class="fw-bold mt-3"><?= e($r['title']) ?></h5>
                            <p class="text-secondary small"><?= e(mb_strimwidth($r['description'], 0, 105, '...')) ?></p>
                            <div class="d-flex justify-content-between align-items-center"><span class="recipe-meta">⏱ <?= (int)$r['cooking_time'] ?> min</span><a href="recipe.php?id=<?= (int)$r['id'] ?>" class="text-orange fw-bold text-decoration-none">View recipe →</a></div>
                        </div>
                    </article>
                </div><?php endforeach; ?>
            <?php if (!$recipes): ?><div class="col-12 text-center py-5 text-secondary">Recipes will appear here once the administrator publishes them.</div><?php endif; ?>
        </div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>