<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="04.1radius.php" method="post">
        <label for="">Radius</label>
        <input type="text" name="radius"> <br>
        <input type="submit" value="calculate">
    </form>
</body>
</html>
<?php
    $radius = $_POST["radius"];
    $circumference = null;  

    $circumference = 2*pi() * $radius;
    $circumference = round($circumference,2);
    echo "The circumference is {$circumference}<br>";

    $Area = null;
    $Area = pi() * pow($radius , 2);
    $Area = round($Area,2);
    echo "The Area is {$Area}<br>";

    $Volume = null;
    $Volume = 4/3 * pi() * pow($radius,3);
    $Volume = round($Volume,2);
    echo" The Volume is {$Volume}"
?>