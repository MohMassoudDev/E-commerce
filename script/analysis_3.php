<?php 

$querys_1 = "SELECT COUNT(Pro_id) AS counter FROM `products` WHERE cat_name = 'Home furnitures';";
$result = mysqli_query($conn, $querys_1);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_pie_1 = $row['counter'];

}

$querys_2 = "SELECT COUNT(Pro_id) AS counter FROM `products` WHERE cat_name = 'Office furnishings';";
$result = mysqli_query($conn, $querys_2);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_pie_2 = $row['counter'];

}

$querys_3 = "SELECT COUNT(Pro_id) AS counter FROM `products` WHERE cat_name = 'internal design';";
$result = mysqli_query($conn, $querys_3);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_pie_3 = $row['counter'];

}

?>