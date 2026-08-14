<?php

class User{

    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    public function checkEmail($email){
        $sql = "SELECT * FROM users WHERE email='$email'";
        return $this->conn->query($sql);
    }

    public function createUser($fullname, $email, $password){
        $sql = "INSERT INTO users(fullname,email,password)
                VALUES('$fullname','$email','$password')";
        return $this->conn->query($sql);
    }
}

?>