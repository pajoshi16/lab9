<?php 
$title = "Sign Up";
include 'includes/header.php'; 
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <!-- Signup Card -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Create Your Account</h4>
                </div>

                <div class="card-body">

                    <!-- Error message -->
                    <?php if (isset($_SESSION['signup_error'])): ?>
                        <div class="alert alert-danger">
                            <?php 
                                echo $_SESSION['signup_error']; 
                                unset($_SESSION['signup_error']);
                            ?>
                        </div>
                    <?php endif; ?>

                    <!-- Signup Form -->
                    <form method="POST" action="signup.php">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">User Name</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Province</label>
                                <select name="province" class="form-control" required>
                                    <option value="">Select Province</option>
                                    <option value="Ontario">Ontario</option>
                                    <option value="Quebec">Quebec</option>
                                    <option value="British Columbia">British Columbia</option>
                                    <option value="Alberta">Alberta</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control" required>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="agree_terms" class="form-check-input" required>
                            <label class="form-check-label">I agree to the Terms and Conditions</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Create Account</button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
