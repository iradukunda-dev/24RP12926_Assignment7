<?php
// if(empty($user)){
//     header("location:signin.php");
// }
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: signin.php");
    exit;
}

$user = $_SESSION["user"];
?>
<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h2>Welcome, <?= $user["username"] ?>!</h2>
    <p>Your email: <?= $user["email"] ?></p>
    <a href="logout.php"><button>Logout</button></a>
</div>
