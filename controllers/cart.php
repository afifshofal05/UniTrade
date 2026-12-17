<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION["id"];
require_once __DIR__ . "/../models/Cart.php";
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Order.php";
$cart = new Cart($conn);
$product = new Product($conn);
$order = new Order($conn);
if (isset($_POST["add"])) {
    $cart->add($id, (int)$_POST["product_id"]);
}
if (isset($_POST["remove"])) {
    $cart->remove($id, (int)$_POST["product_id"]);
}
$message = "";
if (isset($_POST["confirm"])) {
    $item = $product->findById((int)$_POST["product_id"]);
    if (!$item) {
        $message = "Product not found.";
    }
    else if ($item["user_id"] == $id) {
        $message = "You cannot order your own product.";
    }
    else if ($order->insert($id, (int)$_POST["product_id"])) {
        $cart->remove($id, (int)$_POST["product_id"]);
        $message = "Your order has been placed successfully!";
    }
    else {
        $message = "Unable to confirm this item.";
    }
}
$cartPage = true;
$result = $cart->getAll($id);
require __DIR__ . "/../views/cart.php";

?>
