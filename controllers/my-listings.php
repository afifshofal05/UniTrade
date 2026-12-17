<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION["id"];
require_once __DIR__ . "/../models/Product.php";
$product = new Product($conn);
if (isset($_POST["delete"])) {
    $productId = (int)$_POST["product_id"];
    $row = $product->findById($productId);
    if ($row && $row["user_id"] == $id) {
        if ($product->delete($productId, $id)) {
            unlink(__DIR__ . "/../uploads/" . $row["image"]);
        }
    }
    header("Location: my-listings.php");
    exit();
}
$mine = true;
$result = $product->getMine($id);
require __DIR__ . "/../views/my-listings.php";

?>
