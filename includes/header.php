<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Algoma University'; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- CSS Files -->
    <link rel="stylesheet" href="/Final/css/styles.css">
    <link rel="stylesheet" href="/Final/css/navbar.css">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/Final/img/favicon.ico">
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

        <!-- LOGO / BRAND (goes to real Algoma website) -->
        <a class="navbar-brand" href="https://algomau.ca/" target="_blank">
            Algoma University
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- LEFT NAV -->
            <div class="navbar-nav me-auto">

                <!-- REAL ALGOMA HOME PAGE -->
                <a class="nav-link" href="https://algomau.ca/" target="_blank">
                    Home
                </a>

                <!-- Your local lab solutions page -->
                <a class="nav-link" href="/Final/labsolutions.php">
                    Lab Solutions
                </a>
            </div>

            <!-- RIGHT NAV -->
            <div class="navbar-nav">
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>

                    <span class="navbar-text me-3">
                        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>

                    <a class="nav-link" href="/Final/logout.php">Logout</a>

                <?php else: ?>

                    <a class="nav-link" href="/Final/signupform.php">Sign Up</a>
                    <a class="nav-link" href="/Final/loginform.php">Login</a>

                <?php endif; ?>
            </div>

        </div>
    </div>
</nav>

<main class="main-content">
