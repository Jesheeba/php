<!-- logical operators->combine conditional statement 
 
if(condition1 || condition2)


&&->both conditions are true
||->True if any one conditions is true
!->true if false , false if true
-->

<?php
    $temp= 25;
    if($temp >= 0 && $temp <= 30)
    {
        echo"The weather is good <br>";
    }
    else{
        echo"The temperature is not good <br>";
    }

    $temperature = 100;
    $cloudy = true;

    if(!$cloudy)
    {
        echo"It's not cloudy <br>";
    }
    else{
        echo"It's cloudy <br>";
    }

    $age = 18;
    $citizen = true;

    if ( $citizen && $age <= 18)
    {
        echo"You can vote";
    }
    else
    {
        echo"You Cannot vote";
    }

    $children = true;
    $senior = true;
    $ticket = null;

    if ($senior || $children)
    {
        $ticket = 10;
    }
    else
    {
        $ticket = 15;
    }

    echo"The ticket id \${$ticket} ";
?>