<?php

include("../config/db.php");

class User{

    public static function getUserByEmail($email){

        global $conn;

        $sql = "SELECT * FROM users
        WHERE email='$email'";

        return $conn->query($sql);

    }

}

?>