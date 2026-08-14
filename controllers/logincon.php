<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");
require_once("../models/user.php");

$emailError = "";
$passwordError = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];

    $password = $_POST['password'];

   $userModel = new User($conn);

$result = $userModel->checkEmail($email);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if($password == $user['password']){

            $_SESSION['user_id'] =
            $user['id'];

            $_SESSION['fullname'] =
            $user['fullname'];

            header("Location: ../views/dashboard.php");

            exit();

        }else{

            $passwordError =
            "Incorrect password";

        }

    }else{

        $emailError =
        "Email not found";

    }

}
?>