<?php

if(isset($_POST['submit2'])){
  header('location: index.php');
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
    <title>Login</title>

    <!-- Favicon -->
    <link rel="icon" href="asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="stylesheet" href="asset/css/login_form.css">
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
<!-- start body-->
<div id="alerts" class="">
  
  <?php if(isset($_GET['header'])){
     echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
    }     
    ?>

</div>

<script>
    <?php 
    if (isset($_GET['login'])) {
        if ($_GET['login'] === 'true') {

            $print = "alert('Login, Login Succecfully .')";
            echo $print;
        }
    }

    ?>
    
</script>

<center>
<!--start Login Form-->
<div class='Login_form'>
  <div class="container">
    <div class="row">
      <div class="col-sm">
        <form name="myForm" action="script/check_login.php" method="POST">
          <img style="width: 100px; height:100px;border-radius: 25px;" class="image" src="asset/image/logo.png" alt="">
          <h2 class="log" style="color: #D87151;" class="h_login">Login</h2>
          <input name="email" type="email" class="input_form form-control" id="input"  placeholder="Email">
          <input name="password" type="password" class="input_form form-control" id="input" placeholder="Password">
          <h4 class="p_login">Don't have Acount ! <a href="register.php">Register</a></h4><br>
          <input style="margin-top: -10px;" name="submit"  type="submit" class="btn btn-success" value="Login">
          <a style="margin-top: -10px;" href="index.php" class="btn btn-danger">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- end Login Form-->
</center>

 
  
<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="asset/js/login.js"></script>
</body>
</html>