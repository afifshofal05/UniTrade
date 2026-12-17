<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION["id"];

require_once __DIR__ . "/../models/Order.php";

$order = new Order($conn);
$result = $order->getReceived($id);

require __DIR__ . "/../views/received-orders.php";

?>
