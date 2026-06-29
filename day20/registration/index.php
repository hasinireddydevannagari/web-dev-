<?php

$conn = mysqli_connect("localhost","root","","registrationdb");

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

$message = "";

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        $message = "Passwords do not match!";
    }
    else
    {
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            $message = "Email already registered!";
        }
        else
        {
            $sql = "INSERT INTO users(fullname,email,mobile,password,confirm_password)
                    VALUES('$fullname','$email','$mobile','$password','$confirm_password')";

            if(mysqli_query($conn,$sql))
            {
                $message = "Registration Successful!";
            }
            else
            {
                $message = "Registration Failed!";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Registration System</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:420px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

h2{
    text-align:center;
    color:darkblue;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    box-sizing:border-box;
}

input[type=submit]{
    background:green;
    color:white;
    border:none;
    cursor:pointer;
}

input[type=submit]:hover{
    background:darkgreen;
}

.message{
    text-align:center;
    font-weight:bold;
    color:red;
}

</style>

</head>

<body>

<div class="container">

<h2>User Registration</h2>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<input type="submit" name="register" value="Register">

</form>

<?php

if($message!="")
{
    echo "<p class='message'>$message</p>";
}

?>

</div>

</body>
</html>