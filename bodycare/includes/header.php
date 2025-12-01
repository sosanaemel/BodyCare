    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();

    }
    
    if (!function_exists('h')) {
        function h($string) {
            return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
        }
    }
?>

    
    <!doctype html>
    <html lang="en" dir="ltr">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BodyCare - Premium Body Care Packages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-dark"  style="background-color: #e58d99;">
    <div class="container">
        <a class="navbar-brand" href="/bodycare/public/index.php">BodyCare</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="/bodycare/public/index.php">Home</a></li>
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Products</a>
            <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                <li><a class="dropdown-item" href="/bodycare/public/products/Body Wash.php">Body Wash</a></li>
                <li><a class="dropdown-item" href="/bodycare/public/products/Cream.php">Cream</a></li>
                <li><a class="dropdown-item" href="/bodycare/public/products/Perfume Mist.php">Perfume Mist</a></li>
                <li><a class="dropdown-item" href="/bodycare/public/products/Body Oil.php">Body Oil</a></li>

            </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="/bodycare/public/package-builder.php">Package Builder</a></li>
            <li class="nav-item"><a class="nav-link" href="/bodycare/public/contact.php">Contact</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <?php if (!empty($_SESSION['admin_username'])): ?>
            <li class="nav-item"><a class="nav-link" href="/bodycare/admin/dashboard.php">Admin</a></li>
            <li class="nav-item"><a class="nav-link" href="/bodycare/admin/logout.php">Logout</a></li>
            <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/bodycare/admin/login.php">Admin Login</a></li>
            <?php endif; ?>
        </ul>
        </div>
    </div> 
    </nav>