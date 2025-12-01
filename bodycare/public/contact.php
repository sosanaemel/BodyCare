    <?php
    require_once '../includes/db.php';
    require_once '../includes/header.php';

    $pdo = getPDO();
    $success = null;
    $error = null;
    $package_json = $_POST['package_json'] ?? ($_GET['package_json'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['customer_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $pkg = trim($_POST['package_json'] ?? '');

        if ($name === '' || (!filter_var($email, FILTER_VALIDATE_EMAIL) && $email !== '') || mb_strlen($message) < 3) {
            $error = 'Please provide your name and a valid message. Email must be valid if provided.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO inquiries (customer_name, email, phone, message, package_json, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$name, $email, $phone, $message, $pkg]);
                $success = 'Your inquiry has been submitted. We will contact you soon.';
                $package_json = $pkg;
            } catch (Throwable $e) {
                $error = 'Failed to submit inquiry: ' . h($e->getMessage());
            }
        }
    }
    ?>
    <div class="container mt-4">
    <h1>Contact Us</h1>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo h($success); ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo h($error); ?></div>
    <?php endif; ?>

    <?php if ($package_json): ?>
        <div class="mb-3">
        <h5>Selected Package (Preview)</h5>
        <pre class="p-3 bg-light border rounded"><?php echo h($package_json); ?></pre>
        </div>
    <?php endif; ?>

    <form method="post" class="row g-3">
        <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="customer_name" class="form-control" required>
        </div>
        <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="optional">
        </div>
        <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" placeholder="optional">
        </div>
        <div class="col-md-12">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-control" rows="4" required></textarea>
        </div>
        <input type="hidden" name="package_json" value="<?php echo h($package_json); ?>">
        <div class="col-12">
        <button type="submit" class="btn btn-outline-secondary">Submit Inquiry</button>
        </div>
    </form>
    </div>
    <?php require_once  '../includes/footer.php'; ?>