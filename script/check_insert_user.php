<?php


if(isset($_POST['submit'])) {

    $f_name    = $_POST['first_name'];
    $l_name    = $_POST['last_name'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];
    $visa      = $_POST['visa_card'];
    $phone     = $_POST['phone'];
    $addres    = $_POST['address'];
//   $image     = $_FILES['img']['tmp_name'];


  $allowed_exttension = array('gif', 'png', 'jpg', 'jpeg');
  $filename = $_FILES['img']['name'];
  $file_exttension = pathinfo($filename, PATHINFO_EXTENSION);

  if(in_array($file_exttension, $allowed_exttension)) {
    $_SESSION['status'] = "you are allowed with only jpg, png, jpeg and gif ";
    header('Locatio: admin_product_insert.php');;
  } else {
    if(file_exists("image/" . $_FILES['img']['name'])) 
    {
      $filename = $_FILES['img']['name'];
      $_SESSION['status'] = "Image already exsists";
      header('Location: ../admin_category_insert.php');
    } else {

        $sql  = "INSERT INTO  `user` (`user_id` ,`f_name` ,`l_name` ,`email` ,`password` ,`visa_card` ,`phone` ,`address` ,`user_img`) 
        VALUES (NULL ,  '".$f_name."',  '".$l_name."',  '".$email."',  '".$password."',  '".$visa."',  '".$phone."',  '".$addres."',  '".$uploaded_file."')";

        $result = mysqli_query($conn, $sql);

            if($result) 
            {
                move_uploaded_file($_FILES['img']['tmp_name'], "image/". $_FILES['img']['name']);
                $_SESSION['status'] = "Image Stored Successfully ";
                header('Location: ../admin_product_insert.php');
            } else {
                $_SESSION['status'] = "Image Not Instaled ";
            }
        }
  }
}

?>