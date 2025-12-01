<?php
require_once '../../includes/db.php';
require_once '../../includes/header.php';

$pdo = getPDO();
$items = [];
try {
    $stmt = $pdo->prepare("SELECT id, name, description, image_path FROM products WHERE active = 1 AND category = 'lotion' ORDER BY created_at DESC");
    $stmt->execute();
    $items = $stmt->fetchAll();
} catch (Throwable $e) {}
$items = [
    [
        'name' => 'Perfume Mist',
        'description' => 'A fragrance mist in the \'Cheirosa 62\' scent.',
        'image_path' => 'assets/images/perfume mist1.jpg'
    ],
    [
        'name' => 'Perfume Mist',
        'description' => ' A perfume mist from the Cheirosa fragrance collection.',
        'image_path' => 'assets/images/perfume mist2.jpg'
    ]
];
?>

<div class="container mt-4">

    <!-- Banner فوق المنتجات -->
    <div class="hero mb-4 text-center">
        <img src="/bodycare/assets/images/perfume mist.jpg" class="img-fluid rounded" alt="Perfume Mist ">
        <h1 class="display-5 mt-3"> Perfume Mist Collection</h1>
        <p class="lead">Hydrate & Nourish Your Skin with Our Range of Perfume Mists!</p>
        <a href="/bodycare/public/package-builder.php" class="btn btn-primary btn-lg">Build Your Package</a>
    </div>

    <!-- Offers فوق المنتجات -->
    <div class="alert alert-success text-center">
        🌟 Special Offer: Buy 2 Perfume Mists and get 10% OFF!
    </div>

    <!-- Grid المنتجات (لم يتغير من كودك الأصلي) -->
    <h1 class="mb-3">Perfume Mist</h1>
    <div class="row g-4">
        <?php if (!$items): ?>
            <div class="col-12"><div class="alert alert-info">No Perfume Mist products found.</div></div>
        <?php else: foreach ($items as $p): ?>
            <div class="col-md-3">
                <div class="card h-100">
                    <?php if (!empty($p['image_path'])): ?>
                        <img src="/bodycare/<?php echo h($p['image_path']); ?>" class="card-img-top" alt="<?php echo h($p['name']); ?>">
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
        <h3>Why Choose Our Perfume Mists?</h3>
        <ul>
            <li>Deeply hydrates and nourishes all skin types.</li>
            <li>Lightweight formula, absorbs quickly.</li>
            <li>Made with natural ingredients for healthy skin.</li>
            <li>Perfect for daily skincare routine.</li>
        </ul>
    </div>

    <!-- Customer Reviews -->
    <div class="mt-5">
        <h3>Customer Reviews</h3>
        <div class="border p-3 mb-2 rounded">
            <strong>⭐⭐⭐⭐⭐</strong> "The Cocoa Lotion made my skin super soft!"
        </div>
        <div class="border p-3 mb-2 rounded">
            <strong>⭐⭐⭐⭐⭐</strong> "Light and smooth, love the Vanilla scent!"
        </div>
    </div>

    <!-- Call to Action -->
    <div class="mt-5 text-center">
        <a href="/bodycare/public/package-builder.php" class="btn btn-lg btn-success">Build Your Custom Package Now</a>
    </div>

</div>

<?php require_once '../../includes/footer.php'; ?>
