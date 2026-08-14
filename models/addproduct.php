<?php

include("../config/db.php");

class Product{

    public static function insertProduct(
        $name,
        $price,
        $image,
        $category
    ){

        global $conn;

        $sql = "INSERT INTO products
        (product_name, product_price, product_image, category)

        VALUES

        ('$name','$price','$image','$category')";

        return $conn->query($sql);

    }

}

?>