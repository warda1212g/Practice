<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
//   Local variable = function ke andar, function ke saath khatam.
function myRoom() {
    $money = 500; // local variable function k under declared kya h 
    echo $money; // function k under hi call krskty h  
}

myRoom();
// echo $money; // fuynction k bahir nhi call krskty h 


    ?>
</body>
</html>