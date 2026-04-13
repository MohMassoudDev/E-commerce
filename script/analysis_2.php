<?php 


$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-01-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_1 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-02-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_2 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-03-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_3 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-04-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_4 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-05-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_5 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-06-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_6 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-07-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_7 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-08-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_8 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-09-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_9 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-10-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_10 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-11-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_11 = $row['counter'];

}

$query_alanlysis = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order <= '2022-12-00'";
$result = mysqli_query($conn, $query_alanlysis);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_row_12 = $row['counter'];

}
?>