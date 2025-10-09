<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="03index.php" method="post">
        <label for="" > Name:</label>
        <input type="text" name="Name"><br>
        <label for="" > Password:</label>
        <input type="Password" name="Password"><br>
        <input type="submit" name="" value="Submit">
    </form>
</body>
</html>
<?php
    $Name = $_POST["Name"];
    $Password = $_POST["Password"];
    echo" Are you {$Name} , Your Password id {$Password} ryt??";
?>