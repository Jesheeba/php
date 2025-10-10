<!-- switch->replacement to use many elseif statement
     more efficient,less code to write
-->

<?php
$gradee = "A";

if($gradee =="A")
{
    echo"You did great <br>";
}
elseif($gradee == "B")
{
    echo"You did good <br>";
}
elseif($gradee == "C")
{
    echo"You did Okay <br>"; //actually we are using too many statements so instead of using too many switch statements ,we can use switch statement
}
elseif($gradee == "D")
{
    echo"You did poorly <br>";
}
elseif($gradee == "F")
{
    echo"You failed <br>";
}
else
{
    echo"You'r grade is not a valid grade <br>";
}


$grade = "A";

switch($grade)
{
    case "A":
        echo"You did great <br>";
        break;
    case"B":
        echo"You did good <br>";
        break;
    case"C":
        echo"You did Okay <br>";
        break;
    case"D":
        echo"You did poorly <br>";
        break;
    case"F":
        echo"You Failed <br>";
        break;
    default:
        echo"{$grade } is not valid <br>";

}

$date = date("l");
echo"{$date} <br> ";

switch($date)
{
    case "Monday":
        echo "i hate monday <br>";
        break;
    case "Tuesday":
        echo "it is a taco tuesday <br>";
        break;
    default:
        echo"Another normal day in a week <br>";
        break;
}
?>