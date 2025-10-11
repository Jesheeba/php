<!-- isset() = Returns true if a variable is declared and not null
     empty() = Return true if an variable is not declared,false,null -->

<?php
$UserName = "Jesh";

echo isset($UserName)."<br>";


$Name_of_the_user = "jeshee" ; // we can use False,"" an empty string,not having a variable ,True =all we get is true

if(isset($Name_of_the_user))
{
    echo"This variable is Set <br>";
}
else{
    echo "This variable is not a set";
}

$Name_of_the_users = null;

if(empty($Name_of_the_users))
{
    echo"This variable is empty <br>"; // Empty,null,dont have a variable,False
}
else{
    echo "This variable is not empty"; // declare some value "jesh",True
}


?>