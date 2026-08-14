<?php

include("../models/Contact.php");

$nameError = "";
$emailError = "";
$messageError = "";

if(isset($_POST['send_message'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if(empty($name) || empty($email) || empty($message)){
        echo "All fields are required!";
        exit();
    }

    $result = Contact::saveMessage($name, $email, $message);

    if($result){
        header("Location: ../views/thankyou.php");
        exit();
    } else {
        echo "Failed to send message";
    }
}

?>