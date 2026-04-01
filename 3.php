<html>
<head>
<title>CONDITIONAL STATEMENT</title>
</head>

<body>

<u><h1 align="center">CONDITIONAL STATEMENTS</h1></u>

<?php
if (!isset($_POST["submit"])) {
?>

<form method="post" action="">
<b>

Enter the mark (if): 
<input type="text" name="t1" /><br><br>

Enter your favourite bike (switch): 
<input type="text" name="t2" /><br><br>

<input name="submit" type="submit" value="SUBMIT">

</b>
</form>

<?php
}

else {

$marks = $_POST['t1'];
$bikes = strtolower($_POST['t2']); // convert to lowercase

echo "<font size=4><b>Entered marks = $marks</b></font><br><br>";

/* IF CONDITION */

if ($marks < 33) {
echo "Your grade is FAIL";
}

else if ($marks >= 33 && $marks < 50) {
echo "Your grade is D grade";
}

else if ($marks >= 50 && $marks < 65) {
echo "Your grade is C grade";
}

else if ($marks >= 65 && $marks < 80) {
echo "Your grade is B grade";
}

else if ($marks >= 80 && $marks < 90) {
echo "Your grade is A grade";
}

else if ($marks >= 90 && $marks <= 100) {
echo "Your grade is A+ grade";
}

else {
echo "Invalid input";
}

/* SWITCH CONDITION */

echo "<br><br>";

switch ($bikes) {

case "kawasaki":
echo "Your favorite bike is Kawasaki!";
break;

case "ktm":
echo "Your favorite bike is KTM!";
break;

case "yamaha":
echo "Your favorite bike is Yamaha!";
break;

default:
echo "Your favorite bike is neither Kawasaki, KTM nor Yamaha.";
}

}
?>

</body>
</html>