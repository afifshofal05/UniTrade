<?php

require_once __DIR__ . "/db.php";
class Cart
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll($id)
    {
        $sql = "SELECT products.* FROM products INNER JOIN cart ON products.id=cart.product_id WHERE cart.user_id='$id'";
        return mysqli_query($this->conn, $sql);
    }

    public function add($id, $product)
    {
        $sql = "SELECT * FROM products WHERE id='$product' AND user_id!='$id'";
        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 0) {
            return false;
        }

        $sql = "SELECT * FROM cart WHERE user_id='$id' AND product_id='$product'";
        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            return true;
        }

        $sql = "INSERT INTO cart(user_id,product_id) VALUES('$id','$product')";
        return mysqli_query($this->conn, $sql);
    }

    public function remove($id, $product)
    {
        $sql = "DELETE FROM cart WHERE user_id='$id' AND product_id='$product'";
        return mysqli_query($this->conn, $sql);
    }

}

?>
