<html>
<head>
<title>PHP FUNCTIONS</title>
</head>

<body>

<u><h1 align="center">PHP FUNCTIONS</h1></u>

<?php

if (!isset($_POST["submit"])) {

?>

<form method="post" action="">

<b>

Enter 1st int Digit:
<input type="text" name="x" /><br><br>

Enter 2nd int Digit:
<input type="text" name="y" /><br><br>

Enter 1st string value:
<input type="text" name="z" /><br><br>

Enter value for date:
<input type="text" name="d" /><br><br>

Enter value for month:
<input type="text" name="m" /><br><br>

Enter value for year:
<input type="text" name="r" /><br><br>

<input name="submit" type="submit" value="SUBMIT">

</b>

</form>

<?php
}

else {

$a = $_POST['x'];
$b = $_POST['y'];
$c = $_POST['z'];
$d = $_POST['d'];
$m = $_POST['m'];
$y = $_POST['r'];

echo "<b>NUMERIC FUNCTIONS:</b><br>";

echo "Value of first integer : $a <br>";
echo "Value of second integer : $b <br>";

echo "Ceil value : ", ceil($a), "<br>";
echo "Floor value : ", floor($a), "<br>";
echo "Decimal to Binary : ", decbin($a), "<br>";
echo "Power value : ", pow($a,$b), "<br>";
echo "Square root : ", sqrt($a), "<br>";
echo "Random number : ", rand($a,$b), "<br>";
echo "Exponential value : ", exp($a), "<br>";

echo "<br><b>STRING FUNCTIONS:</b><br>";

echo "Given string : $c <br>";
echo "Length : ", strlen($c), "<br>";
echo "Reverse : ", strrev($c), "<br>";
echo "Lower case : ", strtolower($c), "<br>";
echo "Upper case : ", strtoupper($c), "<br>";
echo "Stripslashes : ", stripslashes($c), "<br>";
echo "Ucfirst : ", ucfirst($c), "<br>";
echo "Ucwords : ", ucwords($c), "<br>";
echo "Trim : ", trim($c), "<br>";

echo "<br><b>DATE FUNCTIONS:</b><br>";

echo "Current Date : ", date("d/m/Y"), "<br>";
echo "Date in text : ", date("D M Y"), "<br>";
echo "Time : ", date("h:i:s a"), "<br>";
echo "24-hour Time : ", date("H:i:s"), "<br>";

$timestamp = mktime(0,0,0,$m,$d,$y);

echo "mktime value : $timestamp <br>";

if(checkdate($m,$d,$y))
{
echo "You entered a valid date<br>";
}
else
{
echo "Invalid date<br>";
}

echo "gmdate function : ", gmdate("d-m-Y", $timestamp);

}

?>

</body>
</html>