<?php

session_start();

$conn=mysqli_connect("localhost","root","","logindb");

$message="";

if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];

    $result=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($result)>0)
    {
        $_SESSION['email']=$email;
        header("Location: welcome.php");
        exit();
    }
    else
    {
        $message="Invalid Email or Password!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body{font-family:Arial;background:#f2f2f2;}
.container{width:400px;margin:50px auto;background:white;padding:20px;border-radius:10px;}

input{
width:100%;
padding:10px;
margin:10px 0;
box-sizing:border-box;
}

input[type=submit]{
background:blue;
color:white;
border:none;
}

</style>

</head>

<body>

<div class="container">

<h2>User Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="login" value="Login">

</form>

<p><?php echo $message; ?></p>

<p><a href="register.php">Create New Account</a></p>

</div>

</body>
</html>