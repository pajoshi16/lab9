<?php
$title = "Dashboard";
include 'includes/header.php';

// Protect page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: loginform.php");
    exit();
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <!-- Welcome Card -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Welcome to Your Dashboard</h4>
                </div>

                <div class="card-body">

                    <h5 class="text-center mb-3">
                        Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>! 🎉
                    </h5>

                    <hr>

                    <!-- Account Summary -->
                    <h6 class="mb-3 text-primary">Account Summary</h6>

                    <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                    <p><strong>Member Since:</strong> 
                        <?php 
                        echo isset($_SESSION['created_at']) 
                            ? $_SESSION['created_at'] 
                            : "Recently Registered"; 
                        ?>
                    </p>
                    <p><strong>Account Status:</strong> Active Student</p>

                    <hr>

                    <!-- Quick Actions -->
                    <h6 class="mb-3 text-primary">Quick Actions</h6>

                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-primary flex-fill">My Profile</a>
                        <a href="#" class="btn btn-outline-secondary flex-fill">Edit Account</a>
                        <a href="logout.php" class="btn btn-danger flex-fill">Logout</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
