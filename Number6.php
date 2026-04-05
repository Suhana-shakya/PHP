<?php
//Store
session_start();
$SESSION['username']="John";
$SESSION['role']="Admin";
echo "Session Varibles are set";
echo "<br>";

//Retrieve
echo "Retrieving". "<br>";
echo "Username= " . $SESSION['username']."<br>";
echo "Role= " . $SESSION['role']."<br>";

//Delete
echo "Deleting"."<br>";
session_unset();
session_destroy();
echo "Session destroyed";
?>