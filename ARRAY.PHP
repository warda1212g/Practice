<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <?php
   
   $cars = array('BMw','Corolla','Mehran','Civic');
   //    echo $cars[0];

   echo $cars[0] . "<br/>" .$cars[1] . "<br/>" .$cars[2] . "<br/>" .$cars[3];

//    print_r($cars);



   $myarray =array('warda', 2, 4.5); 
   // In array we use and declared different data types. ARRAY ki bvalues print krwane k lye hm array ka name dete h and uska index number 

//    echo  $myarray[0] ."     ". $myarray[1]. "     ". $myarray[2]


//    Normal Array Mein Hum Index Numbers Se Values Access Karte Thay, Associative Array Mein Hum Index Ki Jagah Name (Key) De Kar Values Access Kar Sakte Hain.

// Normal array m index number khud assign hojata h yha hm index number means keys deskty h .

// Isme hm key dety h then us key ki value


$cars = array("a"=> 'BMw', "b" =>'Corolla', "c" => 'Mehran', "d" => 'Civic');

echo $cars["a"]


    ?>
</body>
</html>