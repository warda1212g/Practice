<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
$tv = "Samsung"; // global variable

function livingRoom() {
    global $tv;
    echo $tv;
}

livingRoom();
?>

</body>
</html>