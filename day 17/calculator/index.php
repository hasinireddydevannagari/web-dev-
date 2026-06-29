<!DOCTYPE html>
<html>
<head>
    <title>PHP Calculator</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container{
            width:350px;
            margin:50px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0px 0px 10px gray;
        }

        h2{
            text-align:center;
            color:darkblue;
        }

        input, select{
            width:100%;
            padding:10px;
            margin:8px 0;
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

        h3{
            color:green;
            text-align:center;
        }
    </style>

</head>
<body>

<div class="container">

<h2>PHP Calculator</h2>

<form method="POST">

    <label>First Number</label>
    <input type="number" name="num1" required>

    <label>Second Number</label>
    <input type="number" name="num2" required>

    <label>Select Operation</label>

    <select name="operation">
        <option value="add">Addition (+)</option>
        <option value="subtract">Subtraction (-)</option>
        <option value="multiply">Multiplication (×)</option>
        <option value="divide">Division (÷)</option>
    </select>

    <input type="submit" name="calculate" value="Calculate">

</form>

<?php

if(isset($_POST['calculate']))
{
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];

    if($operation == "add")
    {
        $result = $num1 + $num2;
    }
    elseif($operation == "subtract")
    {
        $result = $num1 - $num2;
    }
    elseif($operation == "multiply")
    {
        $result = $num1 * $num2;
    }
    elseif($operation == "divide")
    {
        if($num2 != 0)
        {
            $result = $num1 / $num2;
        }
        else
        {
            $result = "Cannot divide by zero!";
        }
    }

    echo "<h3>Result: $result</h3>";
}

?>

</div>

</body>
</html>