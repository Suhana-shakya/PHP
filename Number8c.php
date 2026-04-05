<?php
session_start();
session_unset();
session_destroy();
setcookie('username',null,time()-1);
header("Location: Number8a.php");
exit;
?>