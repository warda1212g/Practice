<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
$percentage = 60;


if ($percentage >= 50) {              // outer if
    echo "PASS<br>";

    if ($percentage >= 80) {          // inner if
        echo "A-1 GRADE";
    } else if ($percentage >= 70) {
        echo "A GRADE";
    } else if ($percentage >= 60) {
        echo "B GRADE";
    } else {
        echo "C GRADE";
    }

} else {
    echo "FAIL";
}
?>


</body>
</html>