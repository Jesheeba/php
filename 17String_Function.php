<?php
    $Username = "Buhh";
    $phone_num = "123-456-789";
    $name = "jeshee Fathima";
    $birth_month = array ("my" , "birth" , "month" , "is" , "June");

    $Username = strtolower($Username); //lowercase (output=>buhh)

    echo $Username."<br>";

    $Username = strtoupper($Username); // Uppercase (output=>BUHH)

    echo $Username."<br>";

    $Username = trim($Username); // Remove the space in front and end (output=>BUHH)

    echo $Username."<br>";

    $Username = str_pad($Username,20,"0"); // output=>BUHH0000000000000000

    echo $Username."<br>";

    $phone_num = str_replace("-","..",$phone_num);

    echo " $phone_num <br>";

    $Username = strrev($Username);

    echo " $Username <br>";

    $Username = str_shuffle($Username);

    echo " $Username <br>";

    $equal = strcmp($Username,"Bruhh"); // if the given strings are same it will return 0 

    echo " $equal <br>";

    $count = strlen($Username);

    echo $count ."<br>";

    $index = strpos($phone_num,"-" );

    echo $index ."<br>";

    $First_five_no = substr($phone_num,0,4);

    echo $First_five_no ."<br>" ;

    $last_name = substr($phone_num,4);

    echo $last_name."<br>" ;

    $full_name = explode(" " ,$name);

    //echo $full_name ; it shows an error because it is an array

    foreach( $full_name as $fname)
    {
        echo "$fname <br>";
    }

    $birth_month = implode("-",$birth_month);

    echo $birth_month ;




?>