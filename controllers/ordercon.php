<?php

include("../models/order.php");

if(isset($_POST['confirm_order'])){

    $product = $_POST['product'];
    $price = $_POST['price'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $location = $_POST['location'];
    $delivery = $_POST['delivery'];
    $total = $_POST['total'];

    $result = Order::insertOrder(
        $product,
        $price,
        $fullname,
        $phone,
        $address,
        $location,
        $delivery,
        $total
    );

    if($result){

        header("Location:../views/thankyou.php");
        exit();

    }else{

        echo "Order Failed";

    }

}

?>