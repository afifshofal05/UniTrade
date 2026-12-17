<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION["id"];

if (!isset($_GET["id"])) {
    header("Location: my-listings.php");
    exit();
}

require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
$error = "";
$productId = (int)$_GET["id"];
$row = $product->findById($productId);
if (!$row || $row["user_id"] != $id) {
    header("Location: my-listings.php");
    exit();
}
$name = $row["name"];
$category = $row["category"];
$type = $row["type"];
$price = $row["price"];
$condition = $row["condition"];
$description = $row["description"];
$image = $row["image"];
$oldImage = $image;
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
        if ($_FILES["image"]["error"] != 4) {
            $image = $product->uploadImage($_FILES["image"]);
        }
        if (!$image) {
            $image = $oldImage;
            $error = "Choose a JPG or PNG image under 5 MB";
        }
        else if ($product->update($productId, $id, $name, $category, $type, $price, $condition, $description, $image)) {
            if ($image != $oldImage) {
                unlink(__DIR__ . "/../uploads/" . $oldImage);
            }
            header("Location: my-listings.php");
            exit();
        }
        else {
            if ($image != $oldImage) {
                unlink(__DIR__ . "/../uploads/" . $image);
            }
            $image = $oldImage;
            $error = "Listing could not be updated";
        }
    }
}
require __DIR__ . "/../views/sell.php";

?>
