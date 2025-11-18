<!-- 6. Create a Secure Registration Form File: register.php

Requirements:

Form Fields:

Full Name (text), Username (text), Email (email), Password (password), Confirm Password (password), Age (number), Submit button

Validation Rules:

Full Name: Required, Minimum 3 characters, Only letters and spaces allowed
Username: Required, 5-15 characters only, Alphanumeric only (a-z, A-Z, 0-9, underscore)
Pattern: /^[a-zA-Z0-9_]{5,15}$/
Email: Required, Valid email format, Must not contain spaces
Password: Required, Minimum 8 characters, Must contain at least one uppercase letter, Must contain at least one lowercase letter, Must contain at least one number, Pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/
Confirm Password: Must match password exactly
Age: Required, Must be numeric, Between 18 and 100
Sanitization:

Use htmlspecialchars() for text fields
Use filter_var() for email
Use trim() to remove extra spaces
Display:

Show specific error for each field
Preserve all field values except passwords
On success, show registration summary
Display password strength indicator (Weak/Medium/Strong) based on validation
Show output for the success and error cases. -->
<?php
// Initialize variables
$fullName = $username = $email = $age = "";
$errors = [];
$passwordStrength = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // SANITIZATION & PRESERVATION
    $fullName = htmlspecialchars(trim($_POST["fullname"]));
    $username = htmlspecialchars(trim($_POST["username"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $age = trim($_POST["age"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // VALIDATION

    // Full Name
    if (empty($fullName)) {
        $errors['fullname'] = "Full Name is required.";
    } elseif (strlen($fullName) < 3) {
        $errors['fullname'] = "Full Name must be at least 3 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullName)) {
        $errors['fullname'] = "Full Name can only contain letters and spaces.";
    }

    // Username
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
        $errors['username'] = "Username must be 5–15 characters (letters, digits, underscore).";
    }

    // Email
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    } elseif (strpos($email, " ") !== false) {
        $errors['email'] = "Email cannot contain spaces.";
    }

    // Password
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors['password'] = "Password must be 8+ chars, contain uppercase, lowercase, and number.";
    }

    // Password Strength
    if (!empty($password)) {
        if (strlen($password) >= 8 &&
            preg_match("/[A-Z]/", $password) &&
            preg_match("/[a-z]/", $password) &&
            preg_match("/\d/", $password)) {
            $passwordStrength = "Strong";
        } elseif (preg_match("/[A-Za-z]/", $password) && strlen($password) >= 6) {
            $passwordStrength = "Medium";
        } else {
            $passwordStrength = "Weak";
        }
    }

    // Confirm Password
    if ($password !== $confirmPassword) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // Age
    if (empty($age)) {
        $errors['age'] = "Age is required.";
    } elseif (!is_numeric($age)) {
        $errors['age'] = "Age must be numeric.";
    } elseif ($age < 18 || $age > 100) {
        $errors['age'] = "Age must be between 18 and 100.";
    }

    // SUCCESS OUTPUT
    if (empty($errors)) {
        echo "<h2>Registration Successful!</h2>";
        echo "Full Name: <strong>$fullName</strong><br>";
        echo "Username: <strong>$username</strong><br>";
        echo "Email: <strong>$email</strong><br>";
        echo "Age: <strong>$age</strong><br>";
        echo "Password Strength: <strong>$passwordStrength</strong><br>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST">

    <!-- FULL NAME -->
    Full Name: <br>
    <input type="text" name="fullname" value="<?= $fullName ?>"><br>
    <span style="color:red"><?= $errors['fullname'] ?? "" ?></span><br><br>

    <!-- USERNAME -->
    Username: <br>
    <input type="text" name="username" value="<?= $username ?>"><br>
    <span style="color:red"><?= $errors['username'] ?? "" ?></span><br><br>

    <!-- EMAIL -->
    Email: <br>
    <input type="email" name="email" value="<?= $email ?>"><br>
    <span style="color:red"><?= $errors['email'] ?? "" ?></span><br><br>

    <!-- PASSWORD -->
    Password: <br>
    <input type="password" name="password"><br>
    <span style="color:red"><?= $errors['password'] ?? "" ?></span><br>
    Password Strength: <strong><?= $passwordStrength ?></strong><br><br>

    <!-- CONFIRM PASSWORD -->
    Confirm Password: <br>
    <input type="password" name="confirm_password"><br>
    <span style="color:red"><?= $errors['confirm_password'] ?? "" ?></span><br><br>

    <!-- AGE -->
    Age: <br>
    <input type="number" name="age" value="<?= $age ?>"><br>
    <span style="color:red"><?= $errors['age'] ?? "" ?></span><br><br>

    <!-- SUBMIT -->
    <button type="submit">Register</button>

</form>

</body>
</html>
