<?php
// To Write inside file 
// if(isset($_POST['name'])) {
//     $name = $_POST['name'];
//         if(!empty($name)) {
//             $handle = fopen('my_file.txt','a');
//             fwrite($handle, $name."\n");
//             fclose($handle);
//             echo 'added'; 
//         }  else {
//             echo 'pleas type a name'; 
//         }
//  }

 if(isset($_POST['name'])) {
    $name = $_POST['name'];
    if(!empty($name)) {
        $handle = fopen('my_file.txt','a');
        fwrite($handle, $name."\n");
        fclose($handle);
        $readin = file('my_file.txt'); //we use file function to read
        $reading_count = count($readin); //count the number of elements in the array
        echo 'current names in the file : ' ."<br>";
        $count=1;
        foreach($readin as $fname) {
            echo trim($fname); // remove all the spaces
                if($count<$reading_count) {
                     echo ' <br> '; 
                }
            $count++ ;
        } 
    } else {
        echo 'pleas type a name'; 
    } 
}
?>
<form action="test.php" method="POST" >
    Name:<br />
    <input type="text" name="name" /><br /><br />
    <input type="submit" value="submite" />
</form>