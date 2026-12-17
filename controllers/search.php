<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
if (!isset($_POST["value"])) {
    exit();
}
$value = trim($_POST["value"]);
$category = $_POST["category"];
$type = $_POST["type"];
$result = $product->search($value, $category, $type);
require __DIR__ . "/../views/search.php";

?>
