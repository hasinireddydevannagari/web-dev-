<!DOCTYPE html>
<html>
<head>
    <title>Student Result</title>
</head>
<body>

<h2>Student Form</h2>

<form method="POST">

    Name:
    <input type="text" name="name"><br><br>

    Course:
    <input type="text" name="course"><br><br>

    Marks:
    <input type="number" name="marks"><br><br>

    <input type="submit" value="Submit">

</form>

<?php

if(isset($_POST['name']))
{
    $name = $_POST['name'];
    $course = $_POST['course'];
    $marks = $_POST['marks'];

    echo "<hr>";

    echo "<h2>Student Details</h2>";

    echo "<p>Name : $name</p>";
    echo "<p>Course : $course</p>";
    echo "<p>Marks : $marks</p>";

    if($marks >= 35)
    {
        echo "<h3 style='color:green;'>Result : Pass ✅</h3>";
    }
    else
    {
        echo "<h3 style='color:red;'>Result : Fail ❌</h3>";
    }
}

?>

</body>
</html>