<?php
session_start();
if(isset($_SESSION['username'])){
    header("Location: home.php");
    exit();
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $user=$_POST['username'];
    $pass=$_POST['password'];
    if($user=="csd"&&$pass=="12345")
        {
        $_SESSION['username']=$user;
        header("Location:home.php");
        exit();
    } else {
        echo "Invalid Username or Password";
    }
}
?>
<html>
<body>
    <h2>Login Page</h2>
    <form method="POST" action="">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>