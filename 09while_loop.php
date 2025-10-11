<!-- While loop-> do some code infinately while 
    some conditions remains true -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="10while_loop.php" method="post">
        <input type="Submit" name="Stop" value="Stop">
    </form>
</body>
</html>


<?php
    // $counter= 0;
    // while($counter<= 10){
    //     $counter++;
    //     echo $counter ."<br>";
    // }

    $seconds = 0;
    $running = True;

    while($running){
        if(isset($_POST["Stop"]))
        {
            $running = False;
        }
        else
        {
            $seconds++;
            echo $seconds ."<br>";
        }
    }
?>
