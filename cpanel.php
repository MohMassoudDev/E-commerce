<?php
require ('common.php');

// insert from database
if(isset($_POST['submit'])){
    $email      = $_POST['email'];
    $password   = $_POST['password'];
    $query  = "INSERT INTO `project`.`user` (`id`, `f_name`, `l_name`, `email`, `password`)
     VALUES (NULL, '". $first_name ."', '". $last_name ."', '". $email ."', '". $password ."')";
    $result = mysqli_query($conn, $query);
     if ( $result){
        echo '<div class="alert alert-success">
        <strong>Success!</strong> Indicates a successful or positive action.
      </div>';
    }  else {
    echo 'somthing wrong in connect';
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
    <title>Art Design Company-cpanel</title>

    <!-- Favicon -->
    <link rel="icon" href="asset/home/img/core-img/ps-0.jpg">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/font-awesome.min.css">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
      <a href="#" class="navbar-brand">logo</a>
      <div class="all col-sm" style="display: flex;">
      <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"><i class="fa fa-user fa-fw"></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a href="#" class="dropdown-item"><i class="fa fa-user fa-fw"></i>User Profile</a>
              <a href="#" class="dropdown-item"><i class="fa fa-gear fa-fw"></i>Settings</a>
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item"><i class="fa fa-sign-out fa-fw"></i>Log Out</a>
            </div>
          </li>
      <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"><i class="fa fa-bell fa-fw"></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a href="#">
                    <div>
                        <i class="fa fa-comment fa-fw"></i> New Comment
                        <span class="pull-right text-muted small">4 minutes ago</span>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#">
                    <div>
                        <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                        <span class="pull-right text-muted small">12 minutes ago</span>
                    </div>
                </a>
              <a href="#">
                    <div>
                        <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                        <span class="pull-right text-muted small">12 minutes ago</span>
                    </div>
                </a>
            </div>
          </li>
      </div>
      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      
  </div>
</nav>
<!-- end navbar-->
<!-- start body-->
<div class="">

</div>







<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<script src="asset/js/popper.min.js'"></script>
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="asset/js/active.js"></script>
</body>
</html>
