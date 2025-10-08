<?php
//container that contain values is called variables
// String,boolean,integer,float
$name = "bro";
echo"hello {$name}<br>";
$age = 21;
echo"you are {$age} years old <br>";
$gpa = 3.5;
echo"Your cgpa is {$gpa} <br>";
$price=2009;
echo"the price is \${$price} <br>  ";
$online=true;
echo"online Status {$online}";
$food = "pizza";
$quantity=2;
$total = null;
$price=500;
echo"Your have ordered  {$quantity} x {$food}s <br>";
$total=$quantity*$price;
echo"Your total is \${$total} <br>";
?>