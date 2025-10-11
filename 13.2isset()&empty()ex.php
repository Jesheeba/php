<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="13.2isset()&empty()ex.php" method="post">
        <label for="UserName">UserName:</label>
        <input type="text" name="UserName" id="UserName"><br>
        <label for="Password">Password</label>
        <input type="Password" id="Password" name="Password"><br>
        <input type="Submit" name="Submit" value="Submit"><br>
    </form>
</body>
</html>

<?php

    foreach ( $_POST as $key => $Values)
    {
        echo "{$key} = {$Values}";
    }

    if(isset($_POST["Submit"]))
    {
        $UserName = $_POST["UserName"];
        $Password = $_POST["Password"];

        if(empty($UserName || $Password))
        {
            echo "enter your username and password";
        }
        elseif(empty($UserName))
        {
            echo "enter your username";
        }
        elseif(empty($Password ))
        {
            echo "enter your password ";
        }
        else{
            echo "Welcome {$UserName}";
        }
    }
    else
    {
        echo "Try to reload";
    }

?>