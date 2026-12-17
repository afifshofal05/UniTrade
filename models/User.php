<?php

require_once __DIR__ . "/db.php";
class User
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function login($email, $password)
    {
        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function insert($name, $email, $password)
    {
        $sql = "INSERT INTO users(fullname,email,password) VALUES('$name','$email','$password')";
        return mysqli_query($this->conn, $sql);
    }

    public function updateProfile($id, $name, $email)
    {
        $sql = "UPDATE users SET fullname='$name', email='$email' WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }

    public function changePassword($id, $password)
    {
        $sql = "UPDATE users SET password='$password' WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }
}

?>
