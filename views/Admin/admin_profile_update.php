<?php
include ('../../common.php');

if(isset($_POST['submit'])) {

  $f_name = $_POST['first_name'];
  $l_name = $_POST['last_name'];
  $email  = $_POST['email'];
  $password = $_POST['password'];

  // $image     = $_FILES['img']['tmp_name'];


      $sql = "UPDATE `user` SET `f_name` = '". $f_name ."', `l_name` = '". $l_name ."', `email` = '". $email ."', `password` = '". $password ."' WHERE `email` = '". $_SESSION['email'] ."'";
      $query = mysqli_query($conn, $sql);
 

 if ($query) {
  //  echo "uploaded ";
  $_SESSION['f_name'] = $f_name;
  $_SESSION['l_name'] = $l_name;
  $_SESSION['email']  = $email;
  $_SESSION['password'] = $password;
  header('Location:  ../Admin/admin_profile.php');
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
    <title>Home</title>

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
            <a href="../Admin/admin_index.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"> <?php echo $_SESSION['f_name'] . " " . $_SESSION['l_name'];?> <img class="nav_logo" src="<?php echo  '../../' . $_SESSION['image'] ;?>" alt=""></i></a>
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
        <form action="../Admin/admin_profile_update.php" method="POST">
            <div class="row">
                <div class="col-sm">
                    <div class="pic_name">
                        <img style="margin-left: 20px;" class="pic_profile" src="<?php echo  '../../' . $_SESSION['image']  ?>" alt="">
                        <h3>Name :</h3>
                        <input name="first_name" style="width: 120px; display:inline;" type="text" class="inp2_contact form-control" placeholder="<?php echo $_SESSION['f_name'];?>">
                        <input name="last_name" style="width: 120px; display:inline;" type="text" class="inp2_contact form-control" placeholder="<?php echo $_SESSION['l_name'];?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                <div class="information">
                        <h4 class="h_profile">Email :</h4>
                        <input name="email" style="width: 250px;" type="text" class="inp2_contact form-control"  placeholder="<?php echo $_SESSION['email'];?>">
                        <h4 class="h_profile">Password :</h4>
                        <input name="password" style="width: 250px;" type="text" class="inp2_contact form-control" placeholder="<?php echo $_SESSION['password'];?>">
                    </div>
                </div>
            </div>
            <input name="submit" style="margin-top: 20px;" type="submit" class="btn btn-success" value="Save">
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