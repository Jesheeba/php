<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="14RadioButton.php" method="post">
        <input type="radio" name="Credit_Card" value="Visa">
        Visa <br>
        <input type="radio" name="Credit_Card" value="Mastercard">
        Mastercard <br>
        <input type="radio" name="Credit_Card" value="American Express">
        American Express <br>
        <input type="Submit" name="confrim" value="Confrim">

    </form>
</body>
</html>

<?php


    // Sample Outcome

    // if(isset($_POST["confrim"]))
    // {
    //     if(isset($_POST["Credit_Card"]))
    //     {
    //         $Credit_Card = $_POST["Credit_Card"];
    //         echo $Credit_Card;
    //     }
    //     else{
    //         echo"Please Select the option";
    //     }
  
    // }


    // if(isset($_POST["confrim"]))
    // {
    //     $Credit_Card = null;
    //     if(isset($_POST["Credit_Card"]))
    //     {
    //         $Credit_Card = $_POST["Credit_Card"];
    //         // echo $Credit_Card;
    //     }
    //     if($Credit_Card == "Visa" )
    //     {                                                        //we are thinking Switch is more efficient than the ifelse
    //         echo " You Selected Visa";
    //     }
    //     elseif($Credit_Card == "Mastercard" )
    //     {
    //         echo " You Selected Mastercard";
    //     }
    //     elseif($Credit_Card == "American Express" )
    //     {
    //         echo " You Selected American Express";
    //     }
    //     else{
    //         echo "Please make a Selection!!";
    //     }
        
    // }


    if(isset($_POST["confrim"]))
    {
        $Credit_Card = null;
        if(isset($_POST["Credit_Card"]))
        {
            $Credit_Card = $_POST["Credit_Card"];
            // echo $Credit_Card;
        }
        switch($Credit_Card)
        {
            case "Visa":
                echo " You Selected Visa";
                break;
            case "Mastercard":
                echo " You Selected Mastercard";
                break;
            case "American Express":
                echo " You Selected American Express";
                break;
            default:
                echo "Please make a Selection!!";
        }
    }


?>