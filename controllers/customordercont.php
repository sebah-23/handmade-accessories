
<?php
include("../models/custmorder.php");

if(isset($_POST['submit_order'])){

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $product = $_POST['product'];
    $color = $_POST['color'];
    $size = $_POST['size'];
    $note = $_POST['note'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file(
          $tmp,
        "../uploads/".$image
    );
  
    $result = CustomOrder::insertOrder(
        $fullname,
        $phone,
        $product,
        $color,
        $size,
        $image,
        $note
    );
    if($result){

        header("Location: ../views/thankyou.php");
        exit();

    }else{

        echo "Order Failed";

    }

}

?>