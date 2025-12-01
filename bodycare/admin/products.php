    <?php
    require_once '../includes/db.php';
    require_once '../config/config.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../admin/login.php');
        exit;
    }
    require_once '../includes/header.php';
    $pdo = getPDO();
    $msg = null;
    $err = null;

    function handleUpload($fieldName): ?string {
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) return null;
        $tmp = $_FILES[$fieldName]['tmp_name'];
        $name = sanitize_filename(basename($_FILES[$fieldName]['name']));
        $targetDir = ASSETS_IMAGES_DIR ?: ('../assets/images');
        $targetPath = $targetDir . '/' . uniqid('img_') . '_' . $name;
        if (!is_dir($targetDir)) @mkdir($targetDir, 0775, true);
        if (move_uploaded_file($tmp, $targetPath)) {
            $rel = '../assets/images/' . basename($targetPath);
            return $rel;
        }
        return null;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        try {
            if ($action === 'create') {
                $name = trim($_POST['name']);
                $slug = trim($_POST['slug']);
                $desc = trim($_POST['description']);
                $cat = $_POST['category'];
                $active = isset($_POST['active']) ? 1 : 0;
                $img = handleUpload('image');
                $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, image_path, category, active, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$name, $slug, $desc, $img, $cat, $active]);
                $msg = 'Product created.';
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $name = trim($_POST['name']);
                $slug = trim($_POST['slug']);
                $desc = trim($_POST['description']);
                $cat = $_POST['category'];
                $active = isset($_POST['active']) ? 1 : 0;
                $img = handleUpload('image');
                if ($img) {
                    $stmt = $pdo->prepare("UPDATE products SET name=?, slug=?, description=?, image_path=?, category=?, active=? WHERE id=?");
                    $stmt->execute([$name, $slug, $desc, $img, $cat, $active, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE products SET name=?, slug=?, description=?, category=?, active=? WHERE id=?");
                    $stmt->execute([$name, $slug, $desc, $cat, $active, $id]);
                }
                $msg = 'Product updated.';
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
                $stmt->execute([$id]);
                $msg = 'Product deleted.';
            }
        } catch (Throwable $e) {
            $err = 'Error: ' . h($e->getMessage());
        }
    }

    $editItem = null;
    if (isset($_GET['edit'])) {
        $eid = (int)$_GET['edit'];
        $stm = $pdo->prepare("SELECT * FROM products WHERE id=?");
        $stm->execute([$eid]);
        $editItem = $stm->fetch();
    }

    $items = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
    $categories = ['splash' => 'Splash', 'lotion' => 'Lotion', 'body_butter' => 'Body Butter', 'mokhmariyah' => 'mokhmariyah'];
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Manage Products</h1>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

    <div class="form-section mb-4">
        <h5><?php echo $editItem ? 'Edit Product' : 'Create Product'; ?></h5>
        <form method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="action" value="<?php echo $editItem ? 'update' : 'create'; ?>">
        <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo (int)$editItem['id']; ?>"><?php endif; ?>
        <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required value="<?php echo h($editItem['name'] ?? ''); ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" required value="<?php echo h($editItem['slug'] ?? ''); ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
            <?php foreach ($categories as $k => $v): ?>
                <option value="<?php echo h($k); ?>" <?php echo (($editItem['category'] ?? '') === $k) ? 'selected' : ''; ?>><?php echo h($v); ?></option>
            <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?php echo h($editItem['description'] ?? ''); ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="col-md-6 d-flex align-items-center">
            <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" name="active" id="activeCheck" <?php echo ((int)($editItem['active'] ?? 1) === 1) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="activeCheck">Active</label>
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-outline-secondary" type="submit"><?php echo $editItem ? 'Update' : 'Create'; ?></button>
            <?php if ($editItem): ?><a class="btn btn-outline-secondary" href="/bodycare/admin/products.php">Cancel</a><?php endif; ?>
        </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
        <thead>
            <tr>
            <th>ID</th><th>Name</th><th>Category</th><th>Active</th><th>Image</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $p): ?>
            <tr>
                <td><?php echo (int)$p['id']; ?></td>
                <td><?php echo h($p['name']); ?></td>
                <td><?php echo h($categories[$p['category']] ?? $p['category']); ?></td>
                <td><?php echo (int)$p['active'] ? 'Yes' : 'No'; ?></td>
                <td><?php if ($p['image_path']): ?><img src="<?php echo h($p['image_path']); ?>" alt="" width="60"><?php endif; ?></td>
                <td>
                <a class="btn btn-sm btn-outline-primary" href="../admin/products.php?edit=<?php echo (int)$p['id']; ?>">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Delete this product?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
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