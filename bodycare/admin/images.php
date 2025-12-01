    <?php
    require_once '../includes/db.php';
    require_once '../config/config.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../admin/login.php');
        exit;
    }
    require_once '../includes/header.php';

    $msg = null; $err = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $name = sanitize_filename(basename($_FILES['image']['name']));
            $dir = ASSETS_IMAGES_DIR ?: ( '../assets/images');
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            $target = $dir . '/' . uniqid('asset_') . '_' . $name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $msg = 'Image uploaded: ' . h(basename($target));
            } else {
                $err = 'Upload failed.';
            }
        } else {
            $err = 'No file selected or upload error.';
        }
    }

    $images = [];
    $imgDir = ASSETS_IMAGES_DIR ?: ( '../assets/images');
    if (is_dir($imgDir)) {
        $images = array_values(array_filter(scandir($imgDir), function($f) use ($imgDir) {
            return is_file($imgDir . '/' . $f) && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $f);
        }));
    }
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Manage Images</h1>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

    <div class="form-section mb-4">
        <h5>Upload Image</h5>
        <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>
        <div class="col-md-6">
            <button class="btn btn-primary" type="submit">Upload</button>
        </div>
        </form>
    </div>

    <div class="row g-3">
        <?php foreach ($images as $img): ?>
        <div class="col-md-3">
            <div class="card">
            <img src="<?php echo '../assets/images/' . h($img); ?>" class="card-img-top" alt="">
            <div class="card-body">
                <p class="card-text small"><?php echo h($img); ?></p>
            </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    </div>
    <?php require_once  '../includes/footer.php'; ?>