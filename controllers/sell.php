<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION["id"];
require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
$error = "";
$name = "";
$category = "";
$type = "";
$price = "";
$condition = "";
$description = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $category = $_POST["category"];
    $type = $_POST["type"];
    $price = $_POST["price"];
    $condition = $_POST["condition"];
    $description = trim($_POST["description"]);
    if (empty($name) || ($category != "Books" && $category != "Electronics" && $category != "Campus Essentials") || empty($type) || $price == "" || $price < 0 || empty($condition) || empty($description)) {
        $error = "Enter valid item information";
    }
    else {
        $image = $product->uploadImage($_FILES["image"]);
        if (!$image) {
            $error = "Choose a JPG or PNG image under 5 MB";
        }
        else if ($product->insert($id, $name, $category, $type, $price, $condition, $description, $image)) {
            header("Location: my-listings.php");
            exit();
        }
        else {
            unlink(__DIR__ . "/../uploads/" . $image);
            $error = "Listing could not be saved";
        }
    }
}
require __DIR__ . "/../views/sell.php";

?>
