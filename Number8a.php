<?php
if (isset($_COOKIE['username'])) {
session_start();
$_SESSION['username'] = $_COOKIE['username'];
header('location:Number8b.php');
}
$err = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

// Username validation
if (isset($_POST['username']) && !empty($_POST['username']) && trim($_POST['username'])) {
$username = $_POST['username'];

if (!preg_match('/^[a-zA-Z0-9]{3,}$/', $username)) {
$err['username'] = 'Enter valid username (min 3 characters, no spaces)';
}

} else {
$err['username'] = 'Enter username';
}

// Password validation
if (isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password'])) {
$password = $_POST['password'];

if (strlen($password) < 3) {
$err['password'] = 'Password must be at least 3 characters';
}

} else {
$err['password'] = 'Enter password';
}

//connection
$connect = new mysqli('localhost','root','','web');
if (!$connect) {
die('Error on Database Connection');
}
$sql = "Select * from users where username='$username' and password='$password'";
$result = $connect->query($sql);

if ($result->num_rows == 1) {
$loginSuccess = true;
session_start();
$_SESSION['username'] = $username;
} else {
$loginSuccess = false;
}

if ($loginSuccess) {
if (isset($_POST['remember'])) {
setcookie('username',$username,time()+24*3600);
}
$success = "Login Successful!";
header('location:Number8b.php');
} else {
$err['login'] = 'Invalid username or password';
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Login Form</title>
<style>
.error{ color:red; }
.success{ color:green; }
</style>
</head>
<body>

<h1>Login Form</h1>

<form action="" method="post">

<label>Username</label>
<input type="text" name="username" placeholder="Enter Username"
value="<?php echo isset($username)?$username:'' ?>" />
<span class="error"><?php echo isset($err['username'])?$err['username']:''; ?></span>
<br />

<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" />
<span class="error"><?php echo isset($err['password'])?$err['password']:''; ?></span>
<br />

<!-- Remember Me Checkbox -->
<input type="checkbox" name="remember"
<?php echo isset($_COOKIE['username']) ? 'checked' : ''; ?> />
Remember Me
<br />

<span class="error"><?php echo isset($err['login'])?$err['login']:''; ?></span>
<br />

<input type="submit" name="btnLogin" value="Login" />

</form>

<?php
if (isset($success)) {
echo "<p class='success'>$success</p>";
}
?>

</body>
</html>