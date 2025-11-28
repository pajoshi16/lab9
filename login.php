<?php
// login.php - Process login form data

// Start session to store user data
session_start();

// Include database connection
include 'includes/db_conn.php';

// Initialize variables
$email = $password = "";
$error = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize email input
    if (isset($_POST['email'])) {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        if ($email === false) {
            $error = "Invalid email format";
        }
    }
    
    // Get password input
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
        // Remove special characters (basic sanitization)
        $password = preg_replace('/[^a-zA-Z0-9]/', '', $password);
    }
    
    // If no errors, proceed with authentication
    if (empty($error)) {
        try {
            // Prepare SQL statement to prevent SQL injection
            $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            // Check if user exists
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $dbpassword = $user['password'];
                
                // Verify password
                if (password_verify($password, $dbpassword)) {
                    // Password is correct - start user session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['loggedin'] = true;
                    
                    // Redirect to welcome page or dashboard
                    header("Location: welcome.php");
                    exit();
                } else {
                    $error = "Invalid email or password";
                }
            } else {
                $error = "Invalid email or password";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// If we reach here, login failed - redirect back to login form with error
$_SESSION['login_error'] = $error;
header("Location: loginform.php");
exit();
?>