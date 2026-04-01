<html>
<head>
<title>OPERATORS</title>
</head>

<body>

<u><h1 align="center">OPERATORS</h1></u>

<?php
if (!isset($_POST["submit"])) {
?>

<form method="post" action="">

<b>
Enter the First Digit:
<input type="text" name="t1" /><br><br>

Enter the Second Digit:
<input type="text" name="t2" /><br><br>

<input name="submit" type="submit" value="SUBMIT">
</b>

</form>

<?php
}
else {

$a = $_POST['t1'];
$b = $_POST['t2'];

echo "<font size=5><b>A = $a &nbsp;&nbsp; B = $b</b></font><br><br>";

echo "<b><u>ARITHMETIC OPERATORS</u></b><br>";

echo "A + B = ", $a + $b, "<br>";
echo "A - B = ", $a - $b, "<br>";
echo "A * B = ", $a * $b, "<br>";

if($b != 0)
{
echo "A / B = ", $a / $b, "<br>";
echo "A % B = ", $a % $b, "<br>";
}
else
{
echo "Division and Modulus not possible because B = 0<br>";
}

echo "<br><b><u>RELATIONAL OPERATORS</u></b><br>";

echo "A < B = ", ($a < $b ? 'true' : 'false'), "<br>";
echo "A > B = ", ($a > $b ? 'true' : 'false'), "<br>";
echo "A <= B = ", ($a <= $b ? 'true' : 'false'), "<br>";
echo "A >= B = ", ($a >= $b ? 'true' : 'false'), "<br>";
echo "A != B = ", ($a != $b ? 'true' : 'false'), "<br>";
echo "A == B = ", ($a == $b ? 'true' : 'false'), "<br>";
echo "A === B = ", ($a === $b ? 'true' : 'false'), "<br>";

echo "<br><b><u>LOGICAL OPERATORS</u></b><br>";

echo "(A < B) && (B == 0) = ", (($a < $b) && ($b == 0) ? 'true' : 'false'), "<br>";
echo "(A < B) || (B == 0) = ", (($a < $b) || ($b == 0) ? 'true' : 'false'), "<br>";

echo "<br><b><u>INCREMENT AND DECREMENT OPERATORS</u></b><br>";

echo "A = $a <br>";
echo "B = $b <br>";

echo "A++ = ", $a++, "<br>";
echo "B-- = ", $b--, "<br>";
echo "++A = ", ++$a, "<br>";
echo "--B = ", --$b, "<br>";

echo "<br><b><u>ASSIGNMENT OPERATORS</u></b><br>";

echo "A /= B => ", $a /= $b, "<br>";
echo "A %= B => ", $a %= $b, "<br>";
echo "A += B => ", $a += $b, "<br>";
echo "A -= B => ", $a -= $b, "<br>";
echo "A *= B => ", $a *= $b, "<br>";

}
?>

</body>
</html>