<html>
<head>
<title>User Defined Functions</title>
</head>

<body>

<u><h1 align="center">USER DEFINED FUNCTION</h1></u>

<?php

if(!isset($_POST['h1'])) {

?>

<form action="" method="post">

Enter Length / Radius:
<input type="text" name="n1" value="0"> (*Radius for Circle)
<br><br>

Enter Breadth:
<input type="text" name="n2" value="0">
<br><br>

Enter Height:
<input type="text" name="n3" value="0">
<br><br>

<input type="hidden" name="h1" value="">

<input type="submit" value="Circle Area"
onclick="document.forms[0].h1.value=1">

<input type="submit" value="Rectangle Area"
onclick="document.forms[0].h1.value=2">

<input type="submit" value="Rectangle Volume"
onclick="document.forms[0].h1.value=3">

<input type="submit" value="Sum & Average"
onclick="document.forms[0].h1.value=4">

</form>

<?php
}

else{

function carea(){
global $n1;
return pi() * pow($n1,2);
}

function Rectangle($l,$b,$h=1){
return $l * $b * $h;
}

function dfun(){

$array = func_get_args();
$count = func_num_args();

$sum = array_sum($array);

echo "<br>Sum of $count numbers is $sum";
echo "<br>Average of $count numbers is ".($sum/$count);

}

$c = $_POST['h1'];

$n1 = $_POST['n1'];
$n2 = $_POST['n2'];
$n3 = $_POST['n3'];

switch($c){

case 1:

echo "Area of circle with Radius $n1 is ".carea();

break;

case 2:

echo "Area of Rectangle with Length $n1 and Breadth $n2 is ".Rectangle($n1,$n2);

break;

case 3:

echo "Volume of Rectangle with Length $n1, Breadth $n2 and Height $n3 is ".Rectangle($n1,$n2,$n3);

break;

case 4:

dfun(12,24,36,48);

echo "<br>";

dfun(1,714,836,488);

break;

}

}

?>

</body>
</html>