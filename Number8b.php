<?php
session_start();
if (!isset($_SESSION['username'])) {
header('location:Number8a.php');
}
?>
<h1>Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['username'] ?></p>

<a href="Number8c.php">Logout</a>