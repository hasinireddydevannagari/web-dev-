<?php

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

    $sql = "INSERT INTO students(name,email,course)
            VALUES('$name','$email','$course')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Student Saved Successfully!";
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
<title>Insert and Fetch Records</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f2f2f2;
}

.container{
    width:700px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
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

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table,th,td{
    border:1px solid black;
}

th{
    background:#007BFF;
    color:white;
}

th,td{
    padding:10px;
    text-align:center;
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

<h2>Student Records</h2>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['course']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>