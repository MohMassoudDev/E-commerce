<?php 

include ('../common.php');


$query = "DELETE FROM orders WHERE Id_order =" . $_GET['id'];

$result = mysqli_query($conn, $query);

if ($result) {

    
    header('Location: ../views/Admin/admin_index.php?delete=true');
}

?>