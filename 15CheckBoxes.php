<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="15CheckBoxes.php" method="post">
        <input type="checkbox" name="pizza" value="Pizza">
        Pizza <br>
        <input type="checkbox" name="hand burger" value="Hand burger">
        Hand burger <br>
        <input type="checkbox" name="hotdog" value="Hotdog">
        Hot dog <br>
        <input type="checkbox" name="taco" value="Taco">
        Taco <br>
        <input type="submit" name="Submit" >
    </form>
</body>
</html> -->

 <?php
    // if(isset($_POST["Submit"]))
    // {
    //     if(isset($_POST["pizza"]))
    //     {
    //         echo "You like pizza <br>";
    //     }
    //     if(isset($_POST["hand burger"]))
    //     {
    //         echo "You like hand burger <br>";
    //     }
    //     if(isset($_POST["hotdog"]))
    //     {
    //         echo "You like hotdog <br>";
    //     }
    //     if(isset($_POST["taco"]))
    //     {
    //         echo "You like taco <br>";
    //     }


    //     if(empty($_POST["pizza"]))
    //     {
    //         echo "You don't like pizza <br>";
    //     }
    //     if(empty($_POST["hand burger"]))
    //     {
    //         echo "You Don't like hand burger <br>";
    //     }
    //     if(empty($_POST["hotdog"]))
    //     {
    //         echo "You Don't like hotdog <br>";
    //     }
    //     if(empty($_POST["taco"]))
    //     {
    //         echo "You Don't like taco <br>";
    //     }
    // }
?> 



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="15CheckBoxes.php" method="post">
        <input type="checkbox" name="Foods[]" value="Pizza">
        Pizza <br>
        <input type="checkbox" name="Foods[]" value="Hand burger">
        Hand burger <br>
        <input type="checkbox" name="Foods[]" value="Hotdog">
        Hotdog <br>
        <input type="checkbox" name="Foods[]" value="Taco">
        Taco <br>
        <input type="submit" name="Submit" >
    </form>
</body>
</html>

<?php
    if(isset($_POST["Submit"]))
    {
        $foods = $_POST["Foods"];
        foreach( $foods as $food)
        {
            echo $food."<br>";
        }
    }
?>