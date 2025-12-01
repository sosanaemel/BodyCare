    <?php
    require_once  '../includes/db.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
    require_once  '../includes/header.php';
    $pdo = getPDO();
    $counts = [];
    try {
        foreach (['products','product_options','packages','package_items','inquiries','admins'] as $tbl) {
            $counts[$tbl] = (int)$pdo->query("SELECT COUNT(*) AS c FROM {$tbl}")->fetch()['c'];
        }
    } catch (Throwable $e) {}
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Admin Dashboard</h1>
    <div class="row g-3">
        <?php foreach ($counts as $name => $c): ?>
        <div class="col-md-4">
            <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title text-capitalize"><?php echo h(str_replace('_', ' ', $name)); ?></h5>
                <p class="card-text display-6"><?php echo $c; ?></p>
                <?php if ($name === 'products'): ?><a class="btn btn-outline-secondary" href="/bodycare/admin/products.php">Manage</a><?php endif; ?>
                <?php if ($name === 'product_options'): ?><a class="btn btn-outline-secondary" href="/bodycare/admin/options.php">Manage</a><?php endif; ?>
                <?php if ($name === 'packages'): ?><a class="btn btn-outline-secondary" href="/bodycare/admin/packages.php">Manage</a><?php endif; ?>
                <?php if ($name === 'inquiries'): ?><a class="btn btn-outline-secondary" href="/bodycare/admin/inquiries.php">View Inquiries</a><?php endif; ?>
            </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    </div>
    <?php require_once  '../includes/footer.php'; ?>