<?php
include '../../common.php';

if(isset($_POST['submit'])) {

  $pro_id = $_POST['id_pro'];
  $pro_name = $_POST['name_pro'];
  $pro_desc = $_POST['desc_pro'];
  $pro_price = $_POST['price_pro'];
  $cat_name = $_POST['name_cat'];
  $trade_mark = $_POST['trade_mark'];
  // $image     = $_FILES['img']['tmp_name'];

  

        $up_dir="../../image/";
      $file_name = $_FILES['img']['name'];
      $ext=strrchr($file_name,".");
      $ext=strtolower($ext);
      $rnum=rand(0000,99999999999);
      $uploaded_file = $up_dir.$rnum.$ext;
      $tmp=$_FILES['img']['tmp_name'];
      $file_size=$_FILES['img']['size'];
      
      $types=array(".jpg",".gif",".png",".pdf",".doc");
      if (!$tmp){
      
      $pic_url="";
      }
      
      else{
      
        if(in_array($ext,$types)){
      move_uploaded_file($tmp,$uploaded_file);
      $pic_url=$uploaded_file;
                }
      else{
      echo "<p class='warning'> This file not responsible</p>";
      exit;
      }
      } 

      $sql = "UPDATE `products` SET `Pro_id` = '". $pro_id ."', `Pro_name` = '". $pro_name ."', `Pro_desc` = '". $pro_desc ."', `Pro_img` = '". $pic_url ."' , `Pro_trade_mark` = '". $trade_mark ."' WHERE `Pro_id` = '". $pro_id ."'";
      $query = mysqli_query($conn, $sql);
 

 if ($query) {
  //  echo "uploaded ";
  header('Location: ../Admin/admin_products.php');
 } else {
   echo "error ";
 }

  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Product - Update</title>

    <!-- Favicon -->
    <link style="border-radius: 10px;" rel="icon" href="../../asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="../../asset/css/style.css">
    <link rel="stylesheet" href="../../asset/css/scroll.css">
    <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../asset/css/font-awesome.min.css">
</head>

<body>

<!-- start body-->
<div class="">
    
</div>
<!-- start navbar-->
<nav class="navbar navbar-expand-lg navbar-dark ">
      <div class="container">
      <div class="nav_logo"></div>
      <a href="../Admin/admin_index.php" class="navbar-brand"><img class="nav_logo" src="../../asset/image/logo.png" alt=""> Art Design Company</a>
      

      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent" style="margin-left: 60%;">
      <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="../Admin/admin_index.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown">Message <span class="fa fa-envelope fa-fw"></span> </i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <?php 
                // if record there or not 
                include ('../../script/mails.php');
                while($row = mysqli_fetch_array($contact)) {
                        // echo $row['cat_id'];
                        ?>
                    <a href="../Admin/admin_message_details.php?id=<?php echo $row['id']; ?>" class="dropdown-item"><?php echo "<i style='color: #D87151;' class='fa fa-envelope fa-fw'></i> " . $row['date'] . " <br>From : " . $row['name'] . " <br>" . $row['email']  ?></a>
              <?php  
                }
              ?>
            
          </li>
        </ul>
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="../Admin/admin_index.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"> <?php echo $_SESSION['f_name'] . " " . $_SESSION['l_name'];?> <img class="nav_logo" src="<?php echo '../../' . $_SESSION['image'] ;?>" alt=""></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a href="../Admin/admin_profile.php" class="dropdown-item">Profile <i class="fa fa-user fa-fw"></i></a>
              <a href="../Admin/admin_profile_update.php" class="dropdown-item">Setting <i class="fa fa-gear fa-fw"></i></a>
              <div class="dropdown-divider"></div>
              <a href="../../script/log_out.php" class="dropdown-item">Log out <i class="fa fa-sign-out fa-fw"></i></a>
            </div>
          </li>
        </ul>
      
      </div>
      
  </div>
</nav>
<!-- end navbar-->

<!-- start profile user -->

<div class="user_profile">
    <div class="container">
        <form action="" method="post">
            <div class="row">
                <div class="col-sm">
                <h5 style="color:gray;" class="h_profile">Update Product</h5>

                <div class="information">
                        <h5 class="h_profile"> Product ID:</h5>
                        <input name="id_pro" style="width: 150px;" type="text" class="inp2_contact form-control"  placeholder="ID">
                        <h5 class="h_profile">Product Name :</h5>
                        <input name="name_pro" style="width: 250px;" type="text" class="inp2_contact form-control"  placeholder="Product Name">
                        <h5 class="h_profile">Category Name :</h5>
                        <select name="name_cat" style="width: 250px;" class="inp2_contact form-control" id="sel1">
                          <?php 

                            $sql = "SELECT * FROM categories";
                            $query = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_array($query)) {

                              ?>
                            <option><?php echo $row['cat_name'] ?></option>
                            <?php
                            }
                            ?>
                         </select> 
                        <h5 class="h_profile">Description :</h5>
                        <textarea name="desc_pro" style="width: 450px;" class="inp1_contact form-control" id="exampleFormControlTextarea1" rows="4" placeholder="Subject . . ."></textarea>
                        <h5 class="h_profile">Price :</h5>
                        <input name="price_pro" style="width: 250px; padding: 5px;" type="text" class="inp2_contact form-control"  placeholder="Picture">
                        <h5 class="h_profile">Trade Mark :</h5>
                        <input name="trade_mark" style="width: 250px; padding: 5px;" type="text" class="inp2_contact form-control"  placeholder="trade mark">
                        <h5 class="h_profile">Picture :</h5>
                        <input name="img" style="width: 250px; padding: 5px;" type="file" class="inp2_contact form-control"  placeholder="Picture">

                      </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                <input name="submit" style="margin-top: 20px;" type="submit" class="btn btn-primary" value="Update">

                </div>
            </div>
        </form>
    </div>
</div>

<!-- start profile user -->

<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="../../asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="../../asset/js/active.js"></script>
</body>
</html>