<?php
$drink = "chai";

switch ($drink) {
    case "chai":
        echo "<h1>You choose chai </h1>";
        break;
    case "coffee":
        echo "<h1>You choose coffe </h1> ";
        break;
    case "juice":
        echo "<h1>You choose juice </h1>";
        break;
    default:
        echo "No drink selected";
        break;
}
?>
