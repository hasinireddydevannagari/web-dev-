<?php

$conn = mysqli_connect("localhost","root","","studentmanagementdb");

if(!$conn)
{
    die("Connection Failed: ".mysqli_connect_error());
}

$message = "";

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $rollno = $_POST['rollno'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $mobile = $_POST['mobile'];

    $sql = "INSERT INTO students(name,rollno,email,course,mobile)
            VALUES('$name','$rollno','$email','$course','$mobile')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Student Added Successfully!";
    }
    else
    {
        $message = "Error: ".mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Management System</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:850px;
    margin:30px auto;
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

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

table,th,td{
    border:1px solid black;
}

th{
    background:#0d6efd;
    color:white;
}

th,td{
    padding:10px;
    text-align:center;
}

.message{
    color:green;
    text-align:center;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Student Management System</h2>

<form method="POST">

<input type="text" name="name" placeholder="Student Name" required>

<input type="text" name="rollno" placeholder="Roll Number" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="course" placeholder="Course" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<input type="submit" name="save" value="Add Student">

</form>

<?php

if($message!="")
{
    echo "<p class='message'>$message</p>";
}

?>

<h2>Student Records</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Roll No</th>
<th>Email</th>
<th>Course</th>
<th>Mobile</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['rollno']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['mobile']; ?></td>

</tr>

<?php

}

?>

</table>

</div>

</body>
</html>