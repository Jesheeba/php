
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="13isset()&empty().php" method="post">
        <label for="Country" >Enter a country:</label>
        <input type="text" id="Country" name="Country"><br>
        <input type="Submit" value="Submit" >
    </form>
</body>
</html>
<?php
    $Capitals = Array("USA"=>"WashingTon D.C",
                      "Japan"=>"Kyoto",
                      "South Korea"=>"Seoul",
                      "India"=>"New Delhi");

    $Capital =$Capitals[ $_POST["Country"]];
    $Country = $_POST["Country"];



    echo " The Capital of {$Country} is {$Capital} <br>";
?>