<?php
session_start();

if(!isset($_SESSION['username'])){
header("Location:index.php");
}
?>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>
<h2>You are successfull Login</h2>

<a href="logout.php">Logout</a>
