<?php
require ('../../common.php');




$sql = "SELECT * FROM `orders`";
$result_tb = mysqli_query($conn, $sql);

// $result = mysqli_query($conn, $query);
if(! $result_tb){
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
    <title>Admin</title>

    <!-- Favicon -->
    <link style="border-radius: 10px;" rel="icon" href="../../asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="../../asset/css/style.css">
    <link rel="stylesheet" href="../../asset/css/scroll.css">
    <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../asset/css/font-awesome.min.css">
</head>

<body>

<script>
    <?php 
    if (isset($_GET['delete'])) {
        if ($_GET['delete'] === 'true') {

            $print = "alert('Succecfully Delete .')";
            echo $print;
        }
    }

    ?>
</script>
<!-- start body-->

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
            <a href="../Admin/admin_index.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"> <?php echo $_SESSION['f_name'] . " " . $_SESSION['l_name'];?> <img class="nav_logo" src="<?php echo '../../' . $_SESSION['image'];?>" alt=""></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a href="../Admin/admin_profile.php" class="dropdown-item"> <i class="fa fa-user fa-fw"></i>Profile</a>
              <a href="../Admin/admin_profile_update.php" class="dropdown-item"><i class="fa fa-gear fa-fw"></i>Setting </a>
              <div class="dropdown-divider"></div>
              <a href="../../script/log_out.php" class="dropdown-item"> <i class="fa fa-sign-out fa-fw"></i>Log out</a>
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

<div class="table_orders">
    <div class="container">
        <h3 style="color: #D87151; margin-bottom: 10p;">Orders</h3>
        <div class="row">
            <div class="col-sm">
                <table class="table table-dark">
                    <thead>
                        <tr style="font-size: 17px;color:#ddd;">
                        
                        <th scope="col">Order ID</th>
                        <th scope="col">Cart ID</th>
                        <th scope="col">Email</th>
                        <th scope="col">Total</th>
                        <th scope="col">Type Delivery</th>
                        <th scope="col">Payment</th>
                        <th scope="col">Date</th>
                        <th style="text-align: center;" scope="col">Operations</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                    <?php 
                                            // if record there or not 
                                            while($row = mysqli_fetch_array($result_tb)) {
                                                    // echo $row['cat_id'];
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $row['Id_order']; ?></td>
                                                        <td><?php echo $row['Cart_id']; ?></td>
                                                        <td><?php echo $row['Email']; ?></td>
                                                        <td><?php echo $row['Req_total'] . " $"; ?></td>
                                                        <td><?php echo $row['Delivery_type']; ?></td>
                                                        <td><?php echo $row['Payment_method']; ?></td>
                                                        <td><?php echo $row['date_order']; ?></td>
                                                        <td>
                                                            <center>
                                                                <form action="../Admin/admin_cart.php?detail='<?php echo  $row['Cart_id'];?>'&Delivery=<?php echo  $row['Delivery_type'];?>&Payment=<?php echo  $row['Payment_method'];?>" method="POST">
                                                                    <input name="update" style="margin-top: 5%;" type="submit" class="btn btn-primary" value="Show Detail">
                                                                </form>
                                                                <!-- <a href="script/delete_category.php?id='<?php //echo $row['cat_id']; ?>'" style="margin-top: 5%;cursor:pointer;"  class="btn btn-danger">Delete</a> -->
                                                                <a href="../../script/delete_order.php?id='<?php echo $row['Id_order']; ?>'" style="margin-top: 5%;cursor:pointer;"  class="btn btn-danger">Delete</a>
                                                            </center>
                                                        </td>
                                                    </tr>
                                                <?php  


                                            } 
                                        ?>
                        <!-- <tr>
                            <th scope="row">1</th>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                            <td>
                                <button type="button" class="btn_operation btn-primary">Show</button>
                                <button type="button" class="btn_operation btn-danger">Delete</button>
                            </td>
                        </tr>
                        <tr>
                        <th scope="row">2</th>
                            <td>Jacob</td>
                            <td>Thornton</td>
                            <td>@fat</td>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                            <td>
                                <button type="button" class="btn_operation btn-primary">Show</button>
                                <button type="button" class="btn_operation btn-danger">Delete</button>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">3</th>
                            <td>Jacob</td>
                            <td>Thornton</td>
                            <td>@fat</td>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                            <td>
                                <button type="button" class="btn_operation btn-primary">Show</button>
                                <button type="button" class="btn_operation btn-danger">Delete</button>
                            </td>             
                        </tr> -->
                    </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>
<!-- end table cart -->




<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="../../asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="../../asset/js/active.js"></script>
<script>
    $(document).ready(function(){
        $('div.chart').fadeOut(1000, function(){
                $('div.chart').slideDown(1000);
            });
    });
</script>
</body>
</html>