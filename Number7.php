<?php
$cookie_name="user";
$cookie_value="JohnDoe";
setcookie($cookie_name,$cookie_value,time()+(86400*30),"/");
echo "Cookie has been set <br>" ;

if(isset($_COOKIE['user'])){
    echo "user: ".$_COOKIE['user']."<br>";
}else{
    echo "User cookie is not set";
}

setcookie("user","",time()-3600,"/");
echo "Cookie 'user' has been deleted";
?>