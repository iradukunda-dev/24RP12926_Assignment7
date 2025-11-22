<?php
session_start();
include "db/db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST["login"]);
    $password = trim($_POST["password"]);

    if (empty($login) || empty($password)) {
        $error = "All fields are required";
    } else {
        $query = "SELECT * FROM users 
                  WHERE email='$login' OR username='$login'";

        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if ($user["password"] === $password) {
                $_SESSION["user"] = $user;
                header("Location: BookSystem.php");
                exit;
            } else {
                $error = "Wrong password";
            }
        } else {
            $error = "Account not found";
        }
    }
}
?>
<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h2>Sign In</h2>
    <p class="error"><?= $error ?></p>

    <form method="POST">
        <input type="text" name="login" placeholder="Email or Username">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Sign In</button>
    </form>

    <form action="google_login.php">
        <button class="google-btn">Login with Google</button>
    </form>

    <a href="signup.php">Create account</a>
</div>
