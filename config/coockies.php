
<?php


setcookie("Art-Design", "en", time() + 3600, "/");
setcookie("Language", "en", time() + 3600, "/");

if(isset($_COOKIE)){
    if(count($_COOKIE) > 0){
        //echo 'coockie connected is Enable';
    } else {
        //echo "coockie is not connected !!!";
    }
}



?>