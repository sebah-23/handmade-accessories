<?php

include("../models/addproduct.php");

if(isset($_POST['add_product'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image = $_FILES['image']['name'];

    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../uploads/".$image
    );

    $result = Product::insertProduct(
        $name,
        $price,
        $image,
        $category
    );

    if($result){

        header("Location: ../views/uploaded.php");
        exit();

    }else{

        echo "Failed to Upload Product";

    }

}

?>