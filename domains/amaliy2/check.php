<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Oddiy tekshiruv (real loyihada DB bo‘ladi)
if ($username == "admin" && $password == "123") {
    $_SESSION['username'] = $username;
    $_SESSION['login'] = true;

    header("Location: dashboard.php");
    exit();
} else {
    echo "Login yoki parol noto‘g‘ri!";
}
?>