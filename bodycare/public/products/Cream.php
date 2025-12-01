<?php
require_once '../../includes/db.php';
require_once '../../includes/header.php';

$pdo = getPDO();

// مثال منتجات وهمية لو قاعدة البيانات فاضية
$items = [
    [
        'name' => 'Cream Vanilla',
        'description' => 'A hydrating body cream with soft golden shimmer',
        'image_path' => 'assets/images/cream vanilla.jpg'
    ],
    [
        'name' => 'Cream Cocoa',
        'description' => 'A brightening cream with Fruit AHAs and Vitamin C.',
        'image_path' => 'assets/images/cream cocoa.jpg'
    ]
];
?>

<div class="container mt-4">

    <!-- Banner فوق المنتجات -->
    <div class="hero mb-4 text-center">
        <img src="/bodycare/assets/images/cream.jpg" class="img-fluid rounded" alt="Cream Banner">
        <h1 class="display-5 mt-3">Cream Collection</h1>
        <p class="lead">Soft, Nourished & Radiant Skin. Choose your favorite scent and size!</p>
        <a href="/bodycare/public/package-builder.php" class="btn btn-primary btn-lg">Build Your Package</a>
    </div>

    <!-- Offers فوق المنتجات -->
    <div class="alert alert-success text-center">
        🌟 Special Offer: Buy 2 Creams and get 10% OFF!
    </div>

    <!-- المنتجات موجودة هنا كما هي -->
    <h1 class="mb-3">Cream</h1>
    <div class="row g-4">
        <?php if (!$items): ?>
            <div class="col-12"><div class="alert alert-info">No Cream products found.</div></div>
        <?php else: foreach ($items as $p): ?>
            <div class="col-md-3">
                <div class="card h-100">
                    <?php if (!empty($p['image_path'])): ?>
                        <img src="/bodycare/<?php echo h($p['image_path']); ?>" class="card-img-top">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo h($p['name']); ?></h5>
                        <p class="card-text"><?php echo h($p['description']); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <!-- Tips / Benefits بعد المنتجات -->
    <div class="mt-5">
        <h3>Why Choose Our Creams?</h3>
        <ul>
            <li>Deeply moisturizes and nourishes dry skin.</li>
            <li>Made with natural ingredients: Shea, Cocoa, Vanilla & Lavender.</li>
            <li>Soft and smooth skin all day long.</li>
            <li>Perfect for daily skincare routine.</li>
        </ul>
    </div>

    <!-- Customer Reviews -->
    <div class="mt-5">
        <h3>Customer Reviews</h3>
        <div class="border p-3 mb-2 rounded">
            <strong>⭐⭐⭐⭐⭐</strong> "Vanilla Cream made my skin so soft! Highly recommend."
        </div>
        <div class="border p-3 mb-2 rounded">
            <strong>⭐⭐⭐⭐⭐</strong> "Lavender scent is so relaxing, love it!"
        </div>
    </div>

    <!-- Call to Action -->
    <div class="mt-5 text-center">
        <a href="/bodycare/public/package-builder.php" class="btn btn-lg btn-success">Build Your Custom Package Now</a>
    </div>

</div>

<?php require_once '../../includes/footer.php'; ?>
