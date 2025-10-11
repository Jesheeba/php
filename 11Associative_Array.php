<!-- Associative array= an array with a key value pair -->


<?php
    $Capitals = Array("USA"=>"WashingTon D.C",
                      "Japan"=>"Kyoto",
                      "South Korea"=>"Seoul",
                      "India"=>"New Delhi");


    echo $Capitals['India']."<br>";

    $Capitals["USA"] = "Vegas"; //To update a value in the Associative array

    $Capitals["China"] = "Beijing"; // To add an key value pair in an array

    array_pop($Capitals); // To pop an last element in an array

    array_shift($Capitals); // To pop the first pair from the array

    foreach($Capitals as $key => $Value)
    {
        echo "{$key} = {$Value} <br>";
    }

    // To take only keys from the a.array

    $Keys = array_keys($Capitals);

    foreach($Keys as $key){
        echo $key . "<br>";
    }

    // To take only Values from the array

    $Values = array_values($Capitals);

    foreach($Values as $Value){
        echo $Value . "<br>";
    }

    // To flip the key with the values 

    $Capitals = array_flip($Capitals);

    foreach($Capitals as $key => $value)
    {
        echo "{$key} => {$value} <br>";
    }

    // To reverse the 

    $Capitals = array_reverse($Capitals);

    foreach($Capitals as $key => $value)
    {
        echo "{$key} => {$value} <br>";
    }

    // Count of an array

    echo count($Capitals);
?>