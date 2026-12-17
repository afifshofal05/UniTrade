<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
$result = $product->getAll();
require __DIR__ . "/../views/marketplace.php";

?>
