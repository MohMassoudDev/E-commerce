<?php
include 'common.php';


if(isset($_POST['submit'])) {

  $cat_name  = $_POST['name_cat'];
  $cat_desc  = $_POST['desc_cat'];
  $image     = $_FILES['img']['tmp_name'];


  $allowed_exttension = array('gif', 'png', 'jpg', 'jpeg');
  $filename = $_FILES['img']['name'];
  $file_exttension = pathinfo($filename, PATHINFO_EXTENSION);

  if(in_array($file_exttension, $allowed_exttension)) {
    $_SESSION['status'] = "you are allowed with only jpg, png, jpeg and gif ";
    header('Locatio: admin_category_insert.php');;
  } else {
    if(file_exists("image/" . $_FILES['img']['name'])) 
    {
      $filename = $_FILES['img']['name'];
      $_SESSION['status'] = "Image already exsists";
      header('Location: admin_category_insert.php');
    } else {
        $sql = "INSERT INTO `categories` (`cat_id`, `cat_name`, `cat_img`, `cat_desc`) VALUES
        (NULL, '". $cat_name ."', '" . $img ."', '" . $cat_desc ."')";
    
        $result = mysqli_query($conn, $sql);

            if($result) 
            {
                move_uploaded_file($_FILES['img']['tmp_name'], "image/". $_FILES['img']['name']);
                $_SESSION['status'] = "Image Stored Successfully ";
                header('Location: admin_category_insert.php');
            } else {
                $_SESSION['status'] = "Image Not Instaled ";
            }
        }
  }
}

?>