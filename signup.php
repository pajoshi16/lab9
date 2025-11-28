<?php
// signup.php - Process signup form data

session_start();
include 'includes/db_conn.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Combine first + last name into full_name
    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $full_name = trim($first_name . ' ' . $last_name);

    $username = sanitize_input($_POST['username'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = sanitize_input($_POST['password'] ?? '');
    $confirm_password = sanitize_input($_POST['confirm_password'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $province = sanitize_input($_POST['province'] ?? '');
    $postal_code = sanitize_input($_POST['postal_code'] ?? '');

    // Validate fields
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($username)) $errors[] = "Username is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($password)) $errors[] = "Password is required";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email OR username = :username");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $errors[] = "Email or username already exists";
            }

        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }

    if (empty($errors)) {
        try {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // INSERT using full_name (not first/last name)
            $sql = "INSERT INTO users 
            (full_name, email, username, password, address, city, province, postal_code, created_at)
            VALUES 
            (:full_name, :email, :username, :password, :address, :city, :province, :postal_code, NOW())";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':full_name', $full_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':city', $city);
            $stmt->bindParam(':province', $province);
            $stmt->bindParam(':postal_code', $postal_code);

            if ($stmt->execute()) {

                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $full_name;
                $_SESSION['loggedin'] = true;

                $_SESSION['signup_success'] = "Account created successfully! Welcome, $full_name!";

                header("Location: welcome.php");
                exit();
            } else {
                $errors[] = "Failed to create account.";
            }

        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }

    $_SESSION['signup_error'] = implode("<br>", $errors);
    $_SESSION['form_data'] = $_POST;
    header("Location: signupform.php");
    exit();
}

function sanitize_input($data) {
    return preg_replace('/[^a-zA-Z0-9\s@.\-\',#]/', '', htmlspecialchars(stripslashes(trim($data))));
}
?>
