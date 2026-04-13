<?php
require ('../../common.php');

$sql = "SELECT * FROM `shopping` WHERE Cart_id = " . $_GET['detail'] ."";

$result = mysqli_query($conn, $sql);

// $result = mysqli_query($conn, $query);
if(! $result){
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
    <title>Cart</title>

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
<!-- start head body -->
<div class="header">
    <div class="container">
        <div class="row">
            <div class="col-md col-lg ">
                <ul class="ul_header">
                <li><a class="links_header" href="../Admin/admin_index.php" ><i class="fa fa-home"></i> Dashbaord</a></li>
                    <li><a class="links_header" href="../Admin/admin_category.php" >Category</a></li>
                    <li><a class="links_header" href="../Admin/admin_products.php" >Products</a></li>
                    <li><a class="links_header" href="../Admin/admin_orders.php" >Orders</a></li>
                    <li><a class="links_header" href="../Admin/admin_report_pro.php" >Report Products</a></li> 
                </ul>
            </div>
            
        </div>
        
    </div>
</div>
<!-- end head body -->



<!-- start table cart -->

<div class="table_cart">
    <div class="container">
        <div style="margin-top: 20px;" class="row">
            <div class="col">
                <h3 style="color: #D87151; margin-bottom: 10p;">Cart</h3>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table style="width: 800px;" class="table">
                <?php  
                                    while($row = mysqli_fetch_array($result)) {

                                        $_SESSION['print'] = $row['Cart_id'];
                                        $_SESSION['costumer'] = $row['email'];
                                        ?>
                    <thead class="table-dark">
                        <th style="color: #ddd;font-size:17px;font-weight:400;"  scope="col">| <span style="color: #D87151">Cart ID : </span> <?php echo $row['Cart_id'] . '  |'; ?><span style="color: #D87151"> Date : </span><?php echo $row['date'] . '  |'; ?><span style="color: #D87151"> Email : </span><?php echo $row['email'] . '  |'; ?></th> 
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
                         
                            <td style="font-weight: 400;color:#ddd;font-size:17px;" class="table-dark">| <span style="color: #D87151">Total : </span><?php echo $row['Cart_price']; ?> $ | <span style="color: #D87151">delivery : </span><?php echo $_GET['Delivery'] ?> | <span style="color: #D87151"> Payment : </span><?php echo $_GET['Payment'] ?> |</td>
                        </tr>
                        <?php
                            }                           
                          ?>
                    </tbody>
                </table>
            </div>
        </div>
    
    <form action="../../views/Admin/print.php?id=<?php echo $_SESSION['print']; ?>&costumer=<?php echo $_SESSION['costumer'];?>" method="POST">
 
        

        <div class="row">
            <div class="col-sm">
                <a id="btn-back" href="../Admin/admin_index.php" style="margin-top: 20px;width: 120px;height:40px;"  class="btn btn-primary">Back</a>
                <input name="print" type="submit" value="Print proforma"  style="margin-top: 20px;width: 140px;height:40px;"  class="btn btn-primary">

            </div>
        </div>
    </form>





<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="../../asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="../../asset/js/active.js"></script>
<script src="../../asset/js/print_cart.js"></script>
</body>
</html>