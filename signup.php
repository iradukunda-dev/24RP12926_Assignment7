<?php
include "db/db_connect.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm"]);

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $error = "Password must be 6+ characters";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match";
    } else {
        // CHECK IF EMAIL EXISTS
        $checkQuery = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email already exists!";
        } else {
            // INSERT USER INTO DATABASE
            $insert = "INSERT INTO users (username, email, password)
                       VALUES ('$username', '$email', '$password')";

            if (mysqli_query($conn, $insert)) {
                header("Location: signin.php?msg=Account created");
                exit;
            } else {
                $error = "Error saving user!";
            }
        }
    }
}
?>
<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h2>Sign Up</h2>
    <p class="error"><?= $error ?></p>

    <form method="POST">
        <input type="text" name="username" placeholder="Username">
        <input type="text" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <input type="password" name="confirm" placeholder="Confirm Password">
        <button type="submit">Create Account</button>
    </form>

    <a href="signin.php">Already have an account? Sign in</a>
</div>
