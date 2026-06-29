<?php

$conn = mysqli_connect("localhost","root","","logindb");

$message="";

if(isset($_POST['register']))
{
    $fullname=$_POST['fullname'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check)>0)
    {
        $message="Email already exists!";
    }
    else
    {
        mysqli_query($conn,"INSERT INTO users(fullname,email,password)
        VALUES('$fullname','$email','$password')");

        $message="Registration Successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration</title>
<style>
body{font-family:Arial;background:#f2f2f2;}
.container{width:400px;margin:50px auto;background:#fff;padding:20px;border-radius:10px;}
input{width:100%;padding:10px;margin:10px 0;box-sizing:border-box;}
input[type=submit]{background:green;color:white;border:none;}
</style>
</head>
<body>

<div class="container">

<h2>User Registration</h2>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="register" value="Register">

</form>

<p><?php echo $message; ?></p>

<p><a href="login.php">Already have an account? Login</a></p>

</div>

</body>
</html>