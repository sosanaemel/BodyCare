    <?php
    require_once '../includes/db.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../admin/login.php');
        exit;
    }
    require_once '../includes/header.php';
    $pdo = getPDO();
    $msg = null; $err = null;
    $products = $pdo->query("SELECT id, name FROM products ORDER BY name")->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        try {
            if ($action === 'create') {
                $pid = (int)$_POST['product_id'];
                $type = $_POST['option_type'];
                $value = trim($_POST['value']);
                $active = isset($_POST['active']) ? 1 : 0;
                $stmt = $pdo->prepare("INSERT INTO product_options (product_id, option_type, value, active) VALUES (?, ?, ?, ?)");
                $stmt->execute([$pid, $type, $value, $active]);
                $msg = 'Option created.';
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $pdo->prepare("DELETE FROM product_options WHERE id=?")->execute([$id]);
                $msg = 'Option deleted.';
            }
        } catch (Throwable $e) { $err = 'Error: ' . h($e->getMessage()); }
    }

    $opts = $pdo->query("SELECT o.id, o.product_id, p.name AS product_name, o.option_type, o.value, o.active FROM product_options o JOIN products p ON p.id=o.product_id ORDER BY p.name, o.option_type, o.value")->fetchAll();
    $types = ['size' => 'Size', 'intensity' => 'Intensity', 'scent' => 'Scent'];
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Manage Options</h1>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

    <div class="form-section mb-4">
        <h5>Create Option</h5>
        <form method="post" class="row g-3">
        <input type="hidden" name="action" value="create">
        <div class="col-md-4">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-select" required>
            <?php foreach ($products as $p): ?>
                <option value="<?php echo (int)$p['id']; ?>"><?php echo h($p['name']); ?></option>
            <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Type</label>
            <select name="option_type" class="form-select" required>
            <option value="size">Size</option>
            <option value="intensity">Intensity</option>
            <option value="scent">Scent</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Value</label>
            <input type="text" name="value" class="form-control" required>
        </div>
        <div class="col-md-12">
            <div class="form-check">
            <input class="form-check-input" type="checkbox" name="active" id="active">
            <label class="form-check-label" for="active">Active</label>
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-outline-secondary" type="submit">Create</button>
        </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
        <thead><tr><th>ID</th><th>Product</th><th>Type</th><th>Value</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($opts as $o): ?>
            <tr>
                <td><?php echo (int)$o['id']; ?></td>
                <td><?php echo h($o['product_name']); ?></td>
                <td><?php echo h($types[$o['option_type']] ?? $o['option_type']); ?></td>
                <td><?php echo h($o['value']); ?></td>
                <td><?php echo (int)$o['active'] ? 'Yes' : 'No'; ?></td>
                <td>
                <form method="post" class="d-inline" onsubmit="return confirm('Delete this option?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    </div>
    </div>
    <?php require_once '../includes/footer.php'; ?>