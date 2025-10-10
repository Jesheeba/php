<!-- if Statements =condition true --do something
                              false -- print something -->

<?php
    $age = 18;

    if ($age >= 18)
    {
        echo "You may enter in to the website";
    }
    elseif($age == 0)
    {
        echo"You are just born! strictly No!";
    }
    elseif($age < 0)
    {
        echo"You entered an invalid age";
    }
    else
    {
        echo" You must be 18 or 18+ to enter";
    }


    // if statement can also work with boolean


    $adult = true;

    if ($adult == true)  // or if ($adult)
        {
        echo"You may enter this site";
    }
    else{
        echo"You must be an adult to enter";
    }
?>