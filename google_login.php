<?php
session_start();

// Fake Google user
$_SESSION["user"] = [
    "username" => "GoogleUser",
    "email" => "google@example.com"
];

header("Location:   BookSystem.php");
exit;
?>
