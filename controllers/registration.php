<?php

session_start();
require_once __DIR__ . "/../models/User.php";
$user = new User($conn);
if (isset($_SESSION["id"])) {
    header("Location: home.php");
    exit();
}
$error = "";
$message = "";
$name = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Fill in all fields";
    }
    else if ($password != $confirm) {
        $error = "Passwords do not match";
    }
    else if ($user->findByEmail($email)) {
        $error = "Email Already Exists";
    }
    else if ($user->insert($name, $email, $password)) {
        $message = "Registration Successful. Please login.";
    }
}
require __DIR__ . "/../views/registration.php";

?>
