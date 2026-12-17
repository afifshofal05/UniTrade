<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: marketplace.php");
    exit();
}

require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
$row = $product->findById((int)$_GET["id"]);
require __DIR__ . "/../views/product.php";

?>
