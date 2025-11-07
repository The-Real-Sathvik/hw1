<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>
<html>
<body>
<a href="logout.php" style="float:left;font-size:50px">Logout</a>
<span style="float:right;font-size:50px;"><?php echo $_SESSION['username']; ?></span>
<br><br><br>
</body>
</html>