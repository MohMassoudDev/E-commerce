<?php

/*
    - Statistics For Analysis One
    - Analysis buy for All Month's 
    - it's Chart 1 colors Blue *_- 

*/


$query_1 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-01-00' AND '2022-02-00';";
$result = mysqli_query($conn, $query_1);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_1 = $row['counter'];

}

$query_2 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-02-00' AND '2022-03-00';";
$result = mysqli_query($conn, $query_2);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_2 = $row['counter'];

}

$query_3 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-03-00' AND '2022-04-00';";
$result = mysqli_query($conn, $query_3);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_3 = $row['counter'];

}

$query_4 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-04-00' AND '2022-05-00';";
$result = mysqli_query($conn, $query_4);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_4 = $row['counter'];

}

$query_5 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-05-00' AND '2022-06-00';";
$result = mysqli_query($conn, $query_5);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_5 = $row['counter'];

}


$query_6 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-06-00' AND '2022-07-00';";
$result = mysqli_query($conn, $query_6);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_6 = $row['counter'];

}

$query_7 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-07-00' AND '2022-08-00';";
$result = mysqli_query($conn, $query_7);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_7 = $row['counter'];

}

$query_8 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-08-00' AND '2022-09-00';";
$result = mysqli_query($conn, $query_8);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_8 = $row['counter'];

}


$query_9 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-09-00' AND '2022-010-00';";
$result = mysqli_query($conn, $query_9);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_9 = $row['counter'];

}

$query_10 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-10-00' AND '2022-11-00';";
$result = mysqli_query($conn, $query_10);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_10 = $row['counter'];

}

$query_11 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-11-00' AND '2022-12-00';";
$result = mysqli_query($conn, $query_11);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_11 = $row['counter'];

}

$query_12 = "SELECT COUNT(Id_order) AS counter FROM `orders` WHERE date_order BETWEEN '2022-12-00' AND '2022-12-30';";
$result = mysqli_query($conn, $query_12);

// $result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

while($row = mysqli_fetch_array($result)) {
    // echo $row['cat_id'];

    $analysis_12 = $row['counter'];

}
?>