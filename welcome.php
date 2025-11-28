<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: loginform.php');
    exit();
}

$title = "Welcome - Algoma University";
include 'includes/header.php';

// Safely get the first name with a fallback
$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'User');
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card welcome-card">
                <div class="card-header">
                    <h2 class="text-center">Welcome, <?php echo htmlspecialchars($first_name); ?>!</h2>
                </div>
                <div class="card-body text-center">
                    <div class="welcome-icon mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="text-success">Welcome, new member!</h3>
                    <p class="lead">Your account has been created successfully.</p>
                    <p>You are now logged in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                    
                    <div class="mt-4">
                        <a href="index.php" class="btn btn-primary me-2">Go to Home</a>
                        <a href="labsolutions.php" class="btn btn-outline-primary">Access Lab Solutions</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>