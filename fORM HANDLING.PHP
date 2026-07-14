<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM HANDLING</title>
</head>
<body>
    <form action="form handling.php" method="POST">
     NAME : <input type="text" name="name" > <br> <br>
     AGE:  <input type="text" name="age" > <br> <br>
     GENDER: <label >Male:</label><input type="radio" value="male" name="gender" >
             <label >FeMale:</label><input type="radio" value="female" name="gender" > <br> <br>
     CITY: <input type="text" name="city"> <br> <br>
   
    <input type="submit" value="submit" name="submitBTN">

    </form>
</body>
</html>

<?php

if(isset($_POST["submitBTN"])){

$name = $_POST["name"];
$age =  $_POST["age"];
$city = $_POST["city"];
$gender= $_POST["gender"];

echo "<h1>Your Name is" .$name."</h1>";
echo "<h1>Your Age is" .$age."</h1>";
echo "<h1>Your city Name is" .$city."</h1>";
echo "<h1>Your gender is" .$gender."</h1>";
}



?>