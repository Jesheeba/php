<!-- Array = "VAriable " which can store more than one data at a time  -->


<?php
$Foods = array("apple","orange","banana","coconut");
echo $Foods[0]."<br>";
echo $Foods[1]."<br>";

$Foods[0] = "Pineapple";  //to change a particular value in an index

array_push($Foods , "pineapple","Kiwi");  // to add an element in an array

array_pop($Foods);  // this remove the last element in an array

array_shift($Foods); // remove the first element

echo count($Foods); // to count an element in an array


foreach($Foods as $Food)
{
    echo $Food ."<br>";
}


$reversed_Foods = array_reverse($Foods); // reverse an array

foreach($reversed_Foods as $Food)
{
    echo $Food ."<br>";
}


?>