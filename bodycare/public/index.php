    <?php
    require   '../includes/db.php';
    require   '../includes/header.php';


    $pdo = getPDO();
    $categories = [
        'body wash' => 'Body Wash',
        'cream' => 'Cream',
        'perfume mist' => 'Perfume Mist',
        'body oil' => 'Body Oil'
    ];
    $products = [];
    try {
        $stmt = $pdo->query("SELECT id, name, description, image_path, category FROM products WHERE active = 1 ORDER BY created_at DESC LIMIT 8");
        $products = $stmt->fetchAll();
    } catch (Throwable $e) {
        $products = [];
    }
    ?>
    <div class="container mt-4">
    <div class="hero mb-4">
        <div class="hero-content">
        <h1 class="display-5 fw-bold">Premium Body Care Packages</h1>
        <p class="lead">Explore Splash, Lotion, Body Butter, and mokhmariyah. Build your custom package with small size, strong intensity, and cheesecake scent.</p>
        <a href="../public/package-builder.php" class="btn btn-outline-secondary btn-lg">Build Your Package</a>
        </div>
    </div>

    <h2 class="mb-3">Categories</h2>
    <div class="row g-3">
        <div class="col-md-3"><a class="btn btn-outline-secondary w-100" href="../public/products/Body Wash.php">Body Wash</a></div>
        <div class="col-md-3"><a class="btn btn-outline-secondary w-100" href="../public/products/Cream.php">Cream</a></div>
        <div class="col-md-3"><a class="btn btn-outline-secondary w-100" href="../public/products/Perfume Mist.php">Perfume Mist </a></div>
        <div class="col-md-3"><a class="btn btn-outline-secondary w-100" href="../public/products/Body Oil.php">Body Oil</a></div>
    </div>
    
    <h2 class="mt-4 mb-3">Featured Products</h2>
    <div class="row g-4">
        <?php if (!$products): ?>
        <div class="col-12"><div class="alert alert-info">No products found. Please import seed data.</div></div>
        <?php else: ?>
        <?php foreach ($products as $p): ?>
            <div class="col-md-3">
            <div class="card h-100">
                <?php if (!empty($p['image_path'])): ?>
                <img src="/bodycare/<?php echo h($p['image_path']); ?>" class="card-img-top" >
                <?php endif; ?>
                <div class="card-body">
                <h5 class="card-title"><?php echo h($p['name']); ?></h5>
                <p class="card-text"><?php echo h(mb_strimwidth($p['description'] ?? '', 0, 120, '...')); ?></p>
                <?php
                    $cat = $p['category'];
                    $link = $cat === 'cream' ? '../public/products/Cream.php' :
                            ($cat === 'body oil' ? '../public/products/Body Oil.php' :
                            "../public/products/{$cat}.php");
                ?>
                <a href="<?php echo $link; ?>" class="btn btn-outline-secondary">View</a>
                </div>
            </div>
            </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
    </div>
    <?php require_once  '../includes/footer.php'; ?>