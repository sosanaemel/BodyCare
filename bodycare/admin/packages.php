    <?php
    require_once '../includes/db.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../admin/login.php');
        exit;
    }
    require_once '../includes/header.php';
    require_once '../config/config.php';
    $pdo = getPDO();
    $msg = null; $err = null;

    function uploadImage($field): ?string {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
        $name = sanitize_filename(basename($_FILES[$field]['name']));
        $targetDir = ASSETS_IMAGES_DIR ?: ('../assets/images');
        if (!is_dir($targetDir)) @mkdir($targetDir, 0775, true);
        $target = $targetDir . '/' . uniqid('pkg_') . '_' . $name;
        if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
            return '../assets/images/' . basename($target);
        }
        return null;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        try {
            if ($action === 'create_package') {
                $name = trim($_POST['name']);
                $desc = trim($_POST['description']);
                $img = uploadImage('image');
                $active = isset($_POST['active']) ? 1 : 0;
                $pdo->prepare("INSERT INTO packages (name, description, image_path, active, created_at) VALUES (?, ?, ?, ?, NOW())")->execute([$name, $desc, $img, $active]);
                $msg = 'Package created.';
            } elseif ($action === 'delete_package') {
                $id = (int)$_POST['id'];
                $pdo->prepare("DELETE FROM package_items WHERE package_id=?")->execute([$id]);
                $pdo->prepare("DELETE FROM packages WHERE id=?")->execute([$id]);
                $msg = 'Package deleted.';
            } elseif ($action === 'add_item') {
                $pid = (int)$_POST['package_id'];
                $prod = (int)$_POST['product_id'];
                $size = trim($_POST['option_size']);
                $intensity = trim($_POST['option_intensity']);
                $scent = trim($_POST['option_scent']);
                $qty = max(1, (int)$_POST['quantity']);
                $pdo->prepare("INSERT INTO package_items (package_id, product_id, option_size, option_intensity, option_scent, quantity) VALUES (?, ?, ?, ?, ?, ?)")->execute([$pid, $prod, $size, $intensity, $scent, $qty]);
                $msg = 'Item added to package.';
            } elseif ($action === 'delete_item') {
                $id = (int)$_POST['id'];
                $pdo->prepare("DELETE FROM package_items WHERE id=?")->execute([$id]);
                $msg = 'Item removed.';
            }
        } catch (Throwable $e) { $err = 'Error: ' . h($e->getMessage()); }
    }

    $packages = $pdo->query("SELECT * FROM packages ORDER BY created_at DESC")->fetchAll();
    $products = $pdo->query("SELECT id, name FROM products ORDER BY name")->fetchAll();

    // Fetch options grouped by type for selects
    $opt = ['size'=>[], 'intensity'=>[], 'scent'=>[]];
    $optRows = $pdo->query("SELECT product_id, option_type, value FROM product_options WHERE active=1")->fetchAll();
    foreach ($optRows as $r) {
        $opt[$r['option_type']][] = $r;
    }
    ?>
    <div class="container mt-4" id="inquiries">
    <h1 class="mb-3">Manage Packages</h1>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

    <div class="form-section mb-4">
        <h5>Create Package</h5>
        <form method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="action" value="create_package">
        <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="col-md-6 d-flex align-items-center">
            <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" name="active" id="pkgActive">
            <label class="form-check-label" for="pkgActive">Active</label>
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-outline-secondary" type="submit">Create</button>
        </div>
        </form>
    </div>

    <?php foreach ($packages as $pkg): ?>
        <?php
        $items = $pdo->prepare("SELECT i.id, p.name AS product_name, i.option_size, i.option_intensity, i.option_scent, i.quantity FROM package_items i JOIN products p ON p.id = i.product_id WHERE i.package_id = ?");
        $items->execute([(int)$pkg['id']]);
        $items = $items->fetchAll();
        ?>
        <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-1"><?php echo h($pkg['name']); ?> <?php echo (int)$pkg['active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'; ?></h5>
                <p class="card-text"><?php echo h($pkg['description']); ?></p>
            </div>
            <div>
                <form method="post" class="d-inline" onsubmit="return confirm('Delete this package?')">
                <input type="hidden" name="action" value="delete_package">
                <input type="hidden" name="id" value="<?php echo (int)$pkg['id']; ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </div>
            </div>

            <div class="table-responsive mt-3">
            <table class="table table-sm">
                <thead><tr><th>Product</th><th>Size</th><th>Intensity</th><th>Scent</th><th>Qty</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                    <td><?php echo h($it['product_name']); ?></td>
                    <td><?php echo h($it['option_size']); ?></td>
                    <td><?php echo h($it['option_intensity']); ?></td>
                    <td><?php echo h($it['option_scent']); ?></td>
                    <td><?php echo (int)$it['quantity']; ?></td>
                    <td>
                        <form method="post" class="d-inline" onsubmit="return confirm('Remove this item?')">
                        <input type="hidden" name="action" value="delete_item">
                        <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                        <button class="btn btn-sm btn-outline-danger">Remove</button>
                        </form>
                    </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>

            <div class="form-section">
            <h6>Add Item</h6>
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="add_item">
                <input type="hidden" name="package_id" value="<?php echo (int)$pkg['id']; ?>">
                <div class="col-md-3">
                <label class="form-label">Product</label>
                <select name="product_id" class="form-select" required>
                    <?php foreach ($products as $p): ?>
                    <option value="<?php echo (int)$p['id']; ?>"><?php echo h($p['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                </div>
                <div class="col-md-3">
                <label class="form-label">Size</label>
                <input type="text" name="option_size" class="form-control" placeholder="e.g., small" required>
                </div>
                <div class="col-md-3">
                <label class="form-label">Intensity</label>
                <input type="text" name="option_intensity" class="form-control" placeholder="e.g., strong" required>
                </div>
                <div class="col-md-3">
                <label class="form-label">Scent</label>
                <input type="text" name="option_scent" class="form-control" placeholder="e.g., cheesecake" required>
                </div>
                <div class="col-md-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit">Add Item</button>
                </div>
            </form>
            </div>
        </div>
        </div>
    <?php endforeach; ?>
    </div>
    <?php require_once  '../includes/footer.php'; ?>