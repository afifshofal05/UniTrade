<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION["id"];
require_once __DIR__ . "/../models/User.php";
$user = new User($conn);
$row = $user->findById($id);
if(!$row)
{
    header("Location: logout.php");
    exit();
}
$name=$row["fullname"];
$email=$row["email"];
$error="";
$message="";
$passwordError="";
$passwordMessage="";
if(isset($_POST["update"]))
{
    $name=trim($_POST["fullname"]);
    $email=trim($_POST["email"]);
    if(empty($name) || empty($email))
    {
        $error="Enter name and email";
    }
    else
    {
        $existing = $user->findByEmail($email);
        if($existing && $existing["id"] != $id)
        {
            $error="Email Already Exists";
        }
        else
        {
            if($user->updateProfile($id, $name, $email))
            {
                $_SESSION["username"]=$name;
                $message="Profile Updated Successfully";
            }
        }
    }
}
if(isset($_POST["changePassword"]))
{
    $current=$_POST["current"];
    $password=$_POST["password"];
    $confirm=$_POST["confirm"];
    if(empty($current) || empty($password) || empty($confirm))
    {
        $passwordError="Fill in all password fields";
    }
    else if($current!==$row["password"])
    {
        $passwordError="Incorrect Current Password";
    }
    else if($password!==$confirm)
    {
        $passwordError="Passwords do not match";
    }
    else
    {
        if($user->changePassword($id, $password))
        {
            $passwordMessage="Password Changed Successfully";
        }
    }
}
require __DIR__ . "/../views/profile.php";

?>
