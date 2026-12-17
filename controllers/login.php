<?php

session_start();
require_once __DIR__ . "/../models/User.php";
$user = new User($conn);
if (isset($_SESSION["id"])) {
    header("Location: home.php");
    exit();
}
$email = "";
$error = "";
if (isset($_COOKIE["email"])) {
    $email = $_COOKIE["email"];
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    if (empty($email) || empty($password)) {
        $error = "Enter Email and Password";
    }
    else {
        $row = $user->login($email, $password);
        if ($row) {
            setcookie("email",$email,time()+60);
            $_SESSION["id"] = $row["id"];
            $_SESSION["username"] = $row["fullname"];
            header("Location: home.php");
            exit();
        }
        else {
            $error = "Invalid Email or Password";
        }
    }
}
require __DIR__ . "/../views/login.php";

?>
