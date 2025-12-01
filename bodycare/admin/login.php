    <?php
    require_once '../includes/db.php';
    require_once '../includes/header.php';

    $pdo = getPDO();
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password_hash'])) {
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: ../admin/dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials.';
            }
        } catch (Throwable $e) {
            $error = 'Login error: ' . h($e->getMessage());
        }
    }
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Admin Login</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo h($error); ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-12">
        <button type="submit" class="btn btn-outline-secondary">Login</button>
        </div>
    </form>
    </div>
    <?php require_once '../includes/footer.php'; ?>