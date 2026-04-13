<?php
include ('../../common.php');



$query = "SELECT * FROM `shopping` WHERE Cart_id = '" .  $_SESSION['print'] . "'";

$result = mysqli_query($conn, $query);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}


$sql = "SELECT * FROM `user` WHERE `email`='". $_SESSION['costumer'] . "'";

$result2 = mysqli_query($conn, $sql);

// $result = mysqli_query($conn, $query);
if(! $result2){
  die("erorr query !!");
  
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
    <title>Print</title>

    <!-- Favicon -->
    <link rel="icon" href="../../asset/image/logo.png">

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
        <di class="row">
        <div class="nav_logo"></div>
          <a href="../Admin/admin_index.php" class="navbar-brand"><img class="nav_logo" src="../../asset/image/logo.png" alt=""> Art Design Company</a>
        </di>
        <botton id="btn-print" class="btn btn-primery" onclick="print()"  style="width: 120px;height:40px;font-size:large;cursor:pointer;background-color:#D87151;text-align:enter;font-weight:500;"><span class="fa fa-file-pdf-o"></span> Print</botton>

      </div>      
  </div>
</nav>
<!-- end navbar-->

<div class="container">
  <div class="row">
    <div style="margin:30px;" class="informatio_company">
      <div  class="logo_informmatio">
          <img style="margin-left:20px;width: 200px; height:200px;border-radius: 15px;" class="image" src="../../asset/image/logo.png" alt="">
          <h3>Art Design Company</h3>
          
      </div>
    </div>
  </div>
  <div  class="row">
    <div class="col-sm">
    <h2 style="text-align: center;">proforma</h2>

    </div>
  </div>
  <div style="margin-bottom: 40px;" class="row">
    <div class="col-sm">
            <?php  
            while($row = mysqli_fetch_array($result2)) {
        ?>
        <h5 style="margin-top:50px;">To : <?php echo  $row['f_name'] . " " . $row['l_name']; ?><br> Address : <?php echo  $row['address'];?></h5>
        </div>
        <div class="col-sm">
        <h5 style="margin-top:50px;">Date : <?php echo date('Y-M-D'); ?> <br> Tell : <?php echo  $row['phone'];?></h5>

      </div>
        <?php 
        }
        ?>
  </div>
</div>


<div class="container">
        <div class="row">
          <div class="col-sm">
          <table  class="table">
  <?php  
     while($row = mysqli_fetch_array($result)) {
 ?>
      <thead class="table">
          <th style="color: #ddd;font-size:17px;font-weight:400;"  scope="col"><span style="color: #D87151">| Cart ID : </span> <?php echo $row['Cart_id'] . '  .'; ?><br><span style="color: #D87151"> | Date : </span><?php echo $row['date'] . '  .'; ?><br><span style="color: #D87151">| Email : </span><?php echo $row['email'] . '  .'; ?></th> 
      </thead>
      <tbody>
          <tr>
              <td colspan="4">
                  <table style="color:black;font-size:17px;" class="table">
                      <thead>
                          <th scope="col">Name</th> 
                          <th scope="col">Price</th>
                      </thead>
                      <tbody>  
                        <tr>
                            <?php $name =  $row['pro_name']  ?>
                            <td><?php echo $name ?><br></td>
                            <td><?php echo $row['pro_price'] ?></td><br>
                        </tr>
                      </tbody>
                  </table>
              </td>
          </tr>
          <tr>
            
              <td style="font-weight: 400;color:#ddd;font-size:17px;" class="table-dark">| <span style="color: #D87151">Total : </span><?php echo $row['Cart_price']; ?> $ </td>
          </tr>
          <?php
      }                           
      ?>
      </tbody>
  </table>
          </div>
        </div>
        <div style="text-align: center;margin-top: 40px;" class="row">
          <div class="col">
          <h4>Art Design Company (ADC) .</h4>
          <h5 style="margin-top: 40px;">Signature : ...........................</h5>
          </div>
        </div>
</div>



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