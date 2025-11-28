<?php
session_start();
$title = "Home - Algoma University";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="jumbotron">
        <h1 class="display-4">Welcome to Algoma University</h1>
        <p class="lead">Internet Tools Course - Lab Solutions Portal</p>
        <hr class="my-4">
        
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <div class="alert alert-info">
                You are logged in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
            <a class="btn btn-primary btn-lg" href="labsolutions.php" role="button">Access Lab Solutions</a>
        <?php else: ?>
            <p>Please log in to access the lab solutions.</p>
            <a class="btn btn-primary btn-lg" href="loginform.php" role="button">Login</a>
            <a class="btn btn-outline-secondary btn-lg" href="signupform.php" role="button">Sign Up</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>