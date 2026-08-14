<?php
include("../config/db.php");
require_once("../models/user.php");

$userModel = new User($conn);

if(isset($_POST['signup'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = $userModel->checkEmail($email);

    if($check->num_rows > 0){
        echo "Email already exists!";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $userModel->createUser($fullname, $email, $hashedPassword);

        header("Location: ../views/login.php");
        exit();
    }
}
?>