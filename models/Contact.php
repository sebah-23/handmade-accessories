<?php

include("../config/db.php");

class Contact {

    public static function saveMessage($name, $email, $message){

        global $conn;

        $sql = "INSERT INTO contact_messages (name, email, message)
                VALUES ('$name', '$email', '$message')";

        return $conn->query($sql);
    }
}

?>