<?php

include("../config/db.php");

class CustomOrder{

    public static function insertOrder(
        $fullname,
        $phone,
        $product,
        $color,
        $size,
        $image,
        $note
    ){

        global $conn;

        $sql = "INSERT INTO custom_orders
        (fullname,phone,product,color,size,image,note)

        VALUES

        ('$fullname','$phone','$product',
        '$color','$size','$image','$note')";

        return $conn->query($sql);

    }

}

?>