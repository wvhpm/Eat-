<?php
include "dbconnect.php";
if($_POST){
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username,password) VALUES(?,?)";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ss",$username,$password);
    mysqli_stmt_execute($stmt);

    header("Location: login.php");
    exit;
}
?>
<link rel="stylesheet" href="style.php">
<div class="container" style="max-width:400px;margin-top:50px;">
    <h2>Register</h2>
    <form method="post">
        <div class="form-box"><input name="username" placeholder="Username"></div>
        <div class="form-box"><input type="password" name="password" placeholder="Password"></div>
        <button class="submit">Register</button>
    </form>
</div>