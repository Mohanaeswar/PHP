<html>
<head>
<title>LOOPING STATEMENT</title>
</head>

<body>

<u><h1 align="center"><b>LOOPING STATEMENT</b></h1></u><br/><br/>

<?php

if (!isset($_POST["submit"])) {
?>

<form method="post" action="">

<b>

Enter the Student name:
<input type="text" name="x" /><br><br>

Enter the value (a):
<input type="text" name="v" /><br><br>

Number of times Value returns:
<input type="text" name="z" /><br><br>

<input name="submit" type="submit" value="SUBMIT">

</b>

</form>

<?php
}

else {

$find_student = strtolower($_POST['x']); // convert to lowercase
$a = $_POST['v'];
$c = $_POST['z'];

echo "<u><b><font size=4>Analyzing students (while loop)</font></b></u><br><br>";

$student_names = array('ajay','kumar','manish','gokul','suri','ganesh');

$i = 0;

while($i < count($student_names))
{
if($student_names[$i] == $find_student)
{
echo "Student Found<br><br>";
break;
}

$i++;
}

if($i == count($student_names))
{
echo "Student not Found<br><br>";
}

echo "<u><b><font size=4>Arithmetic Operations using (for loop)</font></b></u><br><br>";

for ($b = 1; $b <= $c; $b++)
{

$addition = $a + $b;
$subtraction = $a - $b;
$division = $a / $b;
$product = $a * $b;

echo "Addition of $a + $b = $addition <br/>";
echo "Subtraction of $a - $b = $subtraction <br/>";
echo "Division of $a / $b = $division <br/>";
echo "Product of $a * $b = $product <br/><br/>";

}

}

?>

</body>
</html>