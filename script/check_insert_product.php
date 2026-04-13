<?php
include ('../common.php');


if(isset($_POST['submit'])) {

    $pro_name  = $_POST['name_pro'];
    $pro_desc  = $_POST['desc_pro'];
    $pro_price  = $_POST['price_pro'];
    $name_cat  = $_POST['name_cat'];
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
        $sql = "INSERT INTO `products` (`Pro_name`, `Pro_desc`, `Pro_price`, `Pro_img`, `cat_id`)
        VALUES (\'". $pro_name ."\', \'". $pro_desc ."\', \'". $pro_price ."\', \'". $uploaded_file ."\', \'". $name_cat ."\');";
    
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