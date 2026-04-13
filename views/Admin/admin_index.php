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
                    <li><a class="links_header" href="../Admin/admin_category.php" >Category</a></li>
                    <li><a class="links_header" href="../Admin/admin_products.php" >Products</a></li>
                    <li><a class="links_header" href="../Admin/admin_orders.php" >Orders</a></li>
                    <li><a class="links_header" href="../Admin/admin_report_pro.php" >Report Products</a></li> 
                </ul>
            </div>
            
        </div>
        
    </div>
</div>


<div class="all_chart">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="p_chart">Bar Chart To Analysis : </p>
                <span class="span_chart">A graph of analysis show's the number of order sold in the month per yer .</span>
                    <!-- first chart -->
                <div style="width: 350px;height:300px;border:1px solid #eee;box-shadow: 1px 1px 10px gray;" class="chart">
                
                <canvas id="myChart_1"></canvas>
                </div>
                
                <script src="../../asset/js/chart.min.js"></script>
                <script>
                var label = [
                    'January',
                    'February',
                    'March',
                    'April',
                    'May',
                    'June',
                    'July',
                    'Augost',
                    'Sertember',
                    'Octoper',
                    'November',
                    'December'
                ];

                <?php 
                    // That Include Analysis One  
                    include ('../../script/analysis_1.php');
                ?>
                var data = {
                    labels: label,
                    datasets: [{
                    label: 'Bar Chart Analysis',
                    backgroundColor: 'rgb(4, 125, 200)',
                    borderColor: 'black',
                    padding: '10',
                    data: [
                        <?php echo $analysis_1; ?>,
                        <?php echo $analysis_2; ?>,
                        <?php echo $analysis_3; ?>,
                        <?php echo $analysis_4; ?>,
                        <?php echo $analysis_5; ?>,
                        <?php echo $analysis_6; ?>,
                        <?php echo $analysis_7; ?>,
                        <?php echo $analysis_8; ?>,
                        <?php echo $analysis_9; ?>,
                        <?php echo $analysis_10; ?>,
                        <?php echo $analysis_11; ?>,
                        <?php echo $analysis_12; ?>,
                    ],
                    }]
                };

               

                var config = {
                    type: 'bar',
                    data: data,
                    options: {}
                };
                </script>
                <script>
                var myChart = new Chart(
                    document.getElementById('myChart_1'),
                    config
                );
                </script>
            </div>
            <div class="col">
            <p class="p_chart">Line Chart To Analysis : </p>
            <span class="span_chart">This Analysis To See the analysis of the sale of produts in eah month .</span>
                <!-- Second chart -->
                <div style="width: 350px;height:300px;border:1px solid #eee;box-shadow: 1px 1px 10px gray;" class="chart">
                <canvas id="myChart_2"></canvas>
                </div>
                
                <script src="../../asset/js/chart.min.js"></script>
                <script>
                var label = [
                    'January',
                    'February',
                    'March',
                    'April',
                    'May',
                    'June',
                    'July',
                    'Augost',
                    'Sertember',
                    'Octoper',
                    'November',
                    'December'
                ];

                <?php 
                    // That Include Analysis Two  
                    include ('../../script/analysis_2.php');
                ?>

                var data = {
                    labels: label,
                    datasets: [{
                        label: 'Line Chart Analysis',
                        backgroundColor: 'rgb(241, 229, 7)',
                        borderColor: 'gray',
                        data: [
                            <?php echo $analysis_row_1 ; ?>,
                            <?php echo $analysis_row_2 ; ?>,
                            <?php echo $analysis_row_3 ; ?>,
                            <?php echo $analysis_row_4 ; ?>,
                            <?php echo $analysis_row_5 ; ?>,
                            <?php echo $analysis_row_6 ; ?>,
                            <?php echo $analysis_row_7 ; ?>,
                            <?php echo $analysis_row_8 ; ?>,
                            <?php echo $analysis_row_9 ; ?>,
                            <?php echo $analysis_row_10 ; ?>,
                            <?php echo $analysis_row_11 ; ?>,
                            <?php echo $analysis_row_12 ; ?>
                        ],
                    }]
                };

                var config = {
                    type: 'line',
                    data: data,
                    options: {}
                };
                </script>
                <script>
                var myChart = new Chart(
                    document.getElementById('myChart_2'),
                    config
                );
                </script>
                
            </div>
            <div class="col">
                <!-- Second chart -->
                <p class="p_chart">Bie Chart To Analysis : </p>
                <span class="span_chart">This Analysis To See the number of produts per class of existing items .</span>
                <div style="width: 320px;height:300px;border:1px solid #eee;box-shadow: 1px 1px 10px gray;" class="chart">
                <canvas id="myChart_3"></canvas>
                </div>
                
                <script src="../../asset/js/chart.min.js"></script>
                <script>
                var label = [
                    'Home furnitures',
                    'Office furnishings',
                    'internal design'
                ];

                <?php 
                    // That Include Analysis Two  
                    include ('../../script/analysis_3.php');
                ?>

                var data = {
                    labels: label,
                    datasets: [{
                    label: 'My third dataset',
                    backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(75, 192, 192)',
                    'rgb(255, 205, 86)'
                    ],
                    borderWidth: '0.05px',
                    borderJoinStyle: 'round',
                    data: [
                        <?php echo $analysis_pie_1  ?>, 
                        <?php echo $analysis_pie_2  ?>, 
                        <?php echo $analysis_pie_3  ?>
                        ],
                    }]
                };

                var config = {
                    type: 'polarArea',
                    data: data,
                    options: {}
                };
                </script>
                <script>
                var myChart = new Chart(
                    document.getElementById('myChart_3'),
                    config
                );
                </script>
            </div>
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
<script>
    $(document).ready(function(){
        $('div.chart').fadeOut(1000, function(){
                $('div.chart').slideDown(1000);
            });
    });
</script>
</body>
</html>