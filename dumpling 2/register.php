<?php
include 'dbconnect.php';
if($_POST){
    $user=$_POST['username'];
    $pwd=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $sql="INSERT INTO users(username,password) VALUES(?,?)";
    $stmt=mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ss",$user,$pwd);
    mysqli_stmt_execute($stmt);
    header("Location: login.php");
}
?>
<h2>Register</h2>
<form method="post">
    Username:<input name="username"><br>
    Password:<input type="password" name="password"><br>
    <button>Register</button>
</form>