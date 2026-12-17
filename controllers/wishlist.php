<?php

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION["id"];
require_once __DIR__ . "/../models/Wishlist.php";
$wishlist = new Wishlist($conn);
if (isset($_POST["add"])) {
    $wishlist->add($id, (int)$_POST["product_id"]);
}
if (isset($_POST["remove"])) {
    $wishlist->remove($id, (int)$_POST["product_id"]);
}
$wishlistPage = true;
$result = $wishlist->getAll($id);
require __DIR__ . "/../views/wishlist.php";

?>
