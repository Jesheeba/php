<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="08.2for_loop_down.php" method="post">
        <label for="">Enter a number to count down from:</label><br>
        <input type="text" name="counter"> <br>
        <input type="submit" value="Start">
    </form>
</body>
</html>

<?php
    $Count= $_POST["counter"];

    for($i=$Count;$i > 0; $i--){
        echo $i."<br>";
    }
?>