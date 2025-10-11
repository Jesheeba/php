<!-- Function = write some code once , reuse when you need it --
                typr () after the functiion name to invoke the code
                ex. add() subtract() multiply() divide()  -->

<?php

    function Happy_Birthday($a,$b){
        echo " Happy birthday Dear {$a}!! <br>";
        echo " Happy birthday to you!!  <br>";
        echo " Happy birthday Dear you!!  <br>";
        echo " You are {$b} years old!!  <br> <br>";
    }

    Happy_Birthday("Jeshee",8);
    Happy_Birthday("Jeshee",21);


    function is_Even($num)
    {
        $result = $num%2;
        return $result;
    }

    echo is_Even(11)."<br>";

    //complicated

    function Hypotenuse($a,$b)
    {
        $c = sqrt($a ** 2 + $b ** 2);
        return $c;
    }

    echo Hypotenuse( 4,4)."<br>";
?>