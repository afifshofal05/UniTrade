<?php

require_once __DIR__ . "/db.php";
class Product
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM products";
        return mysqli_query($this->conn, $sql);
    }

    public function featured()
    {
        $sql = "SELECT * FROM products ORDER BY products.id LIMIT 4";
        return mysqli_query($this->conn, $sql);
    }

    public function findById($id)
    {
        $sql = "SELECT products.*, users.fullname AS seller, users.email AS email FROM products INNER JOIN users ON products.user_id=users.id WHERE products.id='$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function category($category)
    {
        $sql = "SELECT * FROM products WHERE category='$category'";
        return mysqli_query($this->conn, $sql);
    }

    public function search($value, $category, $type)
    {
        $sql = "SELECT * FROM products WHERE (name LIKE '%$value%' OR category LIKE '%$value%') AND ('$category'='All' OR category='$category') AND ('$type'='All' OR type='$type')";
        return mysqli_query($this->conn, $sql);
    }

    public function getMine($id)
    {
        $sql = "SELECT * FROM products WHERE products.user_id='$id'";
        return mysqli_query($this->conn, $sql);
    }

    public function uploadImage($file)
    {
        if ($file["error"] != 0 || $file["size"] > 5000000) {
            return false;
        }
        $info = getimagesize($file["tmp_name"]);
        if (!$info) {
            return false;
        }
        if ($info["mime"] == "image/jpeg") {
            $extension = ".jpg";
        }
        else if ($info["mime"] == "image/png") {
            $extension = ".png";
        }
        else {
            return false;
        }
        $image = uniqid("item_") . $extension;
        if (move_uploaded_file($file["tmp_name"], __DIR__ . "/../uploads/" . $image)) {
            return $image;
        }
        return false;
    }

    public function insert($id, $name, $category, $type, $price, $condition, $description, $image)
    {
        $sql = "INSERT INTO products(user_id,name,category,type,price,`condition`,description,image) VALUES('$id','$name','$category','$type','$price','$condition','$description','$image')";
        return mysqli_query($this->conn, $sql);
    }

    public function update($id, $user, $name, $category, $type, $price, $condition, $description, $image)
    {
        $sql = "UPDATE products SET name='$name',category='$category',type='$type',price='$price',`condition`='$condition',description='$description',image='$image' WHERE id='$id' AND user_id='$user'";
        return mysqli_query($this->conn, $sql);
    }

    public function delete($id, $user)
    {
        $sql = "SELECT * FROM products WHERE id='$id' AND user_id='$user'";
        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 0) {
            return false;
        }

        $sql = "DELETE FROM products WHERE id='$id' AND user_id='$user'";
        if (mysqli_query($this->conn, $sql)) {
            $sql = "DELETE FROM cart WHERE product_id='$id'";
            mysqli_query($this->conn, $sql);
            $sql = "DELETE FROM wishlist WHERE product_id='$id'";
            return mysqli_query($this->conn, $sql);
        }
        return false;
    }
}

?>
