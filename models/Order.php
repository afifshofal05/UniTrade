<?php

require_once __DIR__ . "/db.php";

class Order
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function insert($id, $product)
    {
        $sql = "SELECT products.* FROM products INNER JOIN cart ON products.id=cart.product_id
                WHERE cart.user_id='$id' AND products.id='$product' AND products.user_id!='$id'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if (!$row) {
            return false;
        }

        $seller = $row["user_id"];
        $name = mysqli_real_escape_string($this->conn, $row["name"]);
        $type = mysqli_real_escape_string($this->conn, $row["type"]);
        $price = $row["price"];

        $sql = "INSERT INTO orders(buyer_id,seller_id,product_id,product_name,type,price)
                VALUES('$id','$seller','$product','$name','$type','$price')";

        return mysqli_query($this->conn, $sql);
    }

    public function getMine($id)
    {
        $sql = "SELECT orders.*, users.fullname AS seller, products.image
                FROM orders INNER JOIN users ON orders.seller_id=users.id
                LEFT JOIN products ON orders.product_id=products.id
                WHERE orders.buyer_id='$id' ORDER BY orders.id DESC";

        return mysqli_query($this->conn, $sql);
    }

    public function getReceived($id)
    {
        $sql = "SELECT orders.*, users.fullname AS buyer, products.image
                FROM orders INNER JOIN users ON orders.buyer_id=users.id
                LEFT JOIN products ON orders.product_id=products.id
                WHERE orders.seller_id='$id' ORDER BY orders.id DESC";

        return mysqli_query($this->conn, $sql);
    }
}

?>
