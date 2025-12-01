    <?php
    require_once  '../includes/db.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_id'])) {
        header('Location: ../admin/login.php');
        exit;
    }
    require_once '../includes/header.php';
    $pdo = getPDO();
    $inq = $pdo->query("SELECT id, customer_name, email, phone, message, package_json, created_at FROM inquiries ORDER BY created_at DESC")->fetchAll();
    ?>
    <div class="container mt-4">
    <h1 class="mb-3">Inquiries</h1>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Message</th><th>Package</th><th>Date</th></tr></thead>
        <tbody>
            <?php foreach ($inq as $i): ?>
            <tr>
                <td><?php echo (int)$i['id']; ?></td>
                <td><?php echo h($i['customer_name']); ?></td>
                <td><?php echo h($i['email']); ?></td>
                <td><?php echo h($i['phone']); ?></td>
                <td><?php echo h($i['message']); ?></td>
                <td><pre class="small bg-light p-2 border rounded" style="max-width: 360px;"><?php echo h($i['package_json']); ?></pre></td>
                <td><?php echo h($i['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    </div>
    </div>
    <?php require_once '../includes/footer.php'; ?>