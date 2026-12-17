<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
$category = "";
if (isset($_GET["category"])) {
    $category = $_GET["category"];
}
if ($category != "Books" && $category != "Electronics" && $category != "Campus Essentials") {
    header("Location: marketplace.php");
    exit();
}
$result = $product->category($category);
require __DIR__ . "/../views/category.php";

?>
