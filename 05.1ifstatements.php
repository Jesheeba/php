<?php
$hours = 420;
$rate = 15;
$weekly_pay = null;


if($hours <= 0){
    $weekly_pay=0;
}
elseif($hours <= 40)
{
    $weekly_pay = $hours * $rate;
}
else{
    $weekly_pay=$hours * $rate * ($rate*1.5);
}

echo"you made \${$weekly_pay} this week";

?>