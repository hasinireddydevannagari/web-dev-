<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","studentdb");
$conn = mysqli_connect("localhost","root","","studentdb");

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

$message = "";

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students(name, email, course)
            VALUES('$name', '$email', '$course')";

    if(mysqli_query($conn, $sql))
    {
        $message = "Student saved successfully!";
    }
    else
    {
        $message = "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Database</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f2f2f2;
        }

        .container{
            width:400px;
            margin:50px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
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

        input[type="submit"]{
            background:blue;
            color:white;
            border:none;
            cursor:pointer;
        }

        input[type="submit"]:hover{
            background:darkblue;
        }

        .message{
            color:green;
            font-weight:bold;
            text-align:center;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Student Registration</h2>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="text" name="course" placeholder="Enter Course" required>

<input type="submit" name="save" value="Save Student">

</form>

<?php
if($message != "")
{
    echo "<p class='message'>$message</p>";
}
?>

</div>

</body>
</html>