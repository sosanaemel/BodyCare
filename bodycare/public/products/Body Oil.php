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
?>

<div class="container mt-4">

    <!-- Banner فوق المنتجات -->
    <div class="hero mb-4 text-center">
        <img src="/bodycare/assets/images/body oil.jpg" class="img-fluid rounded" alt="Body Oil Banner">
        <h1 class="display-5 mt-3">Body Oil Collection</h1>
        <p class="lead">Hydrate & Nourish Your Skin with Our Range of Body Oils!</p>
        <a href="/bodycare/public/package-builder.php" class="btn btn-primary btn-lg">Build Your Package</a>
    </div>

    <!-- Offers فوق المنتجات -->
    <div class="alert alert-success text-center">
        🌟 Special Offer: Buy 2 Body Oils and get 10% OFF!
    </div>

    <!-- Tips / Benefits بعد المنتجات -->
    <div class="mt-5">
        <h3>Why Choose Our Body Oils?</h3>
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
            <strong>⭐⭐⭐⭐⭐</strong> "Light and smooth, love the Vanilla scent!"
        </div>
    </div>

    <!-- Call to Action -->
    <div class="mt-5 text-center">
        <a href="/bodycare/public/package-builder.php" class="btn btn-lg btn-success">Build Your Custom Package Now</a>
    </div>

</div>

<?php require_once '../../includes/footer.php'; ?>
