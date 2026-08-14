<?php

include("../config/db.php");

class Order{

    public static function insertOrder(
        $product,
        $price,
        $fullname,
        $phone,
        $address,
        $location,
        $delivery,
        $total
    ){

        global $conn;

        $sql = "INSERT INTO orders
        (product_name, price, fullname,
        phone, address, location,
        delivery_fee, total_price)

        VALUES

        ('$product','$price','$fullname',
        '$phone','$address','$location',
        '$delivery','$total')";

        return $conn->query($sql);

    }

}

?>