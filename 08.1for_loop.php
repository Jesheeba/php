<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="08.1for_loop.php" method="post">
        <label for="">Enter a number to count to</label>
        <input type="text" name="counter"> <br>
        <input type="submit" value="Start">
    </form>
</body>
</html>

<?php
    $Count= $_POST["counter"];

    for($i=0;$i<= $Count; $i++){
        echo $i."<br>";
    }
?>