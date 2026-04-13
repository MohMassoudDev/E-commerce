<?php
require ('common.php');

// insert from database
// to not hack password you can use $password = md5($_POST['password'], $x = true);
    if(isset($_POST['submit'])) {


      if (empty($_POST['first_name'])) {
        $err = "Write you First Name";
        header('Location: register.php?header='.$err);
      } else  if (empty($_POST['last_name'])) {
        $err = "Write you Last Name";
        header('Location: register.php?header='.$err);
      } else if (empty($_POST['email'])) {
        $err = "Write you Email";
        header('Location: register.php?header='.$err);
      }
      else if (empty($_POST['password'])) {
        $err = "Write you Password";
        header('Location: register.php?header='.$err);
      } 
      // else if (($_POST['password'] != $_POST['confirm_password'])) {
      //   $err = "Write you Confirm Password ";
      //   header('Location: register.php?header='.$err);
      // } 
      else if (empty($_POST['visa_card'])) {
        $err = "Write you Visa Card ";
        header('Location: register.php?header='.$err);
      } else if (empty($_POST['phone'])) {
        $err = "Write you Phone ";
        header('Location: register.php?header='.$err);
      }else if (empty($_POST['address'])) {
        $err = "Write you Address ";
        header('Location: register.php?header='.$err);
      } if (empty($_POST['check'])) {
        $err = "Please click Agree Of Rules! ";
        header('Location: register.php?header='.$err);
      }

      $f_name    = $_POST['first_name'];
      $l_name    = $_POST['last_name'];
      $email     = $_POST['email'];
      $password  = $_POST['password'];
      $visa      = $_POST['visa_card'];
      $phone     = $_POST['phone'];
      $addres    = $_POST['address'];
      $status    = 2;
      // $img       = $_POST['fileToUpload'];
 
      // $image     = $_FILES['img']['tmp_name'];
    
    
      $up_dir="image/";
      $file_name = $_FILES['img']['name'];
      $ext=strrchr($file_name,".");
      $ext=strtolower($ext);
      $rnum=rand(0000,99999999999);
      $uploaded_file = $up_dir.$rnum.$ext;
      $tmp=$_FILES['img']['tmp_name'];
      $file_size=$_FILES['img']['size'];
      
      $types=array(".jpg",".gif",".png",".pdf",".jpeg");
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
          $sql_1 = "INSERT INTO `custom_card` (`card_id`, `custom_email`, `card_num`, `custom_tel`, `card_pass`, `card_balance`, `custom_address`) VALUES
           (NULL, '".$email."', '".$visa."', '".$phone."', '$password', '20000000', '".$addres."')";
    
          $result_1 = mysqli_query($conn, $sql_1);

          if (! $result_1) {
            echo "error query !";
          }

          $query  = "INSERT INTO  `project`.`user` (
            `user_id` ,
            `f_name` ,
            `l_name` ,
            `email` ,
            `password` ,
            `visa_card` ,
            `phone` ,
            `address` ,
            `user_img`,
            `status`
            )
            VALUES (
            NULL ,  '".$f_name."',  '".$l_name."',  '".$email."',  '".$password."',  '".$visa."',  '".$phone."',  '".$addres."',  '".$uploaded_file."',  '".$status."'
            )";
    
     $result = mysqli_query($conn, $query);
     
    
     if ($result) {
      //  echo "uploaded ";
      ?>
        <script>
          alert("you Registered Now");
        </script>
      <?php
        session_start();
        $_SESSION['email']=$email;
        $_SESSION['f_name']=$row['f_name'];
        $_SESSION['l_name']=$row['l_name'];
        $_SESSION['password']=$row['password'];
        $_SESSION['image']=$row['user_img'];
        $_SESSION['visa']=$row['visa_card'];
        $_SESSION['phone']=$row['phone'];
        $_SESSION['addrss']=$row['address'];
        header("location: views/home/user_home.php?login=true");
     } else {
       echo "error register";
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
    <title>Register</title>

    <!-- Favicon -->
    <link rel="icon" href="asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="stylesheet" href="asset/css/scroll.css">
    <link rel="stylesheet" href="asset/css/register_form.css">
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/font-awesome.min.css">
</head>

<body>
<!-- start navbar-->
<nav class="navbar navbar-expand-lg navbar-dark ">
    <div class="container">
      <div class="nav_logo"></div>
      <a style="margin-right: 80%;" href="index.php" class="navbar-brand"><img class="nav_logo" src="asset/image/logo.png" alt=""> Art Design Company</a>   
  </div>
</nav>
<!-- end navbar-->
<div id="alerts" class="alerts">
        <?php if(isset($_GET['header'])){
     echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
    }     
    ?> 
</div>
<!-- start body-->
<div class="register_form">
  <div class="container">
    <div class="row">
      <div class="col-sm">
        <form enctype="multipart/form-data" action="register.php" method="POST">
        <h4 class="h_register">Register</h4>
          <input name="first_name" type="text" class="input_register form-control" id="exampleFormControlInput1" placeholder="First Name">
          <input name="last_name" type="text" class="input_register form-control" id="exampleFormControlInput1" placeholder="Last Name">
          <input name="email" type="email" class="input_register form-control" id="exampleFormControlInput1" placeholder="Email">
          <input name="password" type="password" class="input_register form-control" id="exampleFormControlInput1" placeholder="Password">
          <input name="Confirm_password" type="password" class="input_register form-control" id="exampleFormControlInput1" placeholder="Confirm Password">
          <input name="visa_card" type="text" class="input_register form-control" id="exampleFormControlInput1" placeholder="Visa Card">
          <input name="img" type="file" class="input_register form-control" id="exampleFormControlInput1" placeholder="Image">
          <input name="address" type="text" class="input_register form-control" id="exampleFormControlInput1" placeholder="Address">
               <input style="width: 120px;" name="phone"t type="tel" class="input_register form-control" id="exampleFormControlInput1" placeholder="Phone Number">
          <h5 class="agree_check"><input name="check" type="checkbox" class="input_check " id="exampleFormControlInput1"> Agree Of Rules</h5>
          <input name="submit" type="submit" class="btn btn-success" value="Register">
          <a href="index.php" class="btn btn-danger">Cancel</a>
        </form>
      </div>
      <div class="col-sm">
      <h4 class="h_register">Help</h4>
      <br>
      <h6>1.Insert All Data to Register if you don't Have Email Please Create One and Try Again .<br> <br>2. Select The Agree to improve you Know All Information About Private and Security .</h6>
      </div>
    </div>
  </div>    
</div>


<hr>
<!-- end  Register Form-->


<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="asset/js/active.js"></script>
<script src="asset/js/login.js"></script>
</body>
</html>