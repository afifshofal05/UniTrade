<?php

require_once __DIR__ . "/db.php";
class Wishlist
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll($id)
    {
        $sql = "SELECT products.* FROM products INNER JOIN wishlist ON products.id=wishlist.product_id WHERE wishlist.user_id='$id'";
        return mysqli_query($this->conn, $sql);
    }

    public function add($id, $product)
    {
        $sql = "SELECT * FROM products WHERE id='$product' AND user_id!='$id'";
        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 0) {
            return false;
        }

        $sql = "SELECT * FROM wishlist WHERE user_id='$id' AND product_id='$product'";
        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            return true;
        }

        $sql = "INSERT INTO wishlist(user_id,product_id) VALUES('$id','$product')";
        return mysqli_query($this->conn, $sql);
    }

    public function remove($id, $product)
    {
        $sql = "DELETE FROM wishlist WHERE user_id='$id' AND product_id='$product'";
        return mysqli_query($this->conn, $sql);
    }
}

?>
