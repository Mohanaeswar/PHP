<html>
<head>
<title>ARRAY</title>
</head>

<body>

<u><h1 align="center">ARRAY</h1></u>

<?php

if (!isset($_POST["submit"])) {

?>

<form method="post" action="">

<b>

Enter the First Name:
<input type="text" name="x" /><br><br>

Enter the Last Name:
<input type="text" name="y" /><br><br>

Enter the phone number:
<input type="text" name="z" /><br><br>

Enter names of OS (comma separated):
<input type="text" name="o" /><br><br>

Enter the processor (comma separated):
<input type="text" name="p" /><br><br>

Enter the memory (comma separated):
<input type="text" name="m" /><br><br>

Enter the hard drive (comma separated):
<input type="text" name="h" /><br><br>

Enter the command:
<input type="text" name="a" /><br><br>

Enter total amount:
<input type="text" name="t" /><br><br>

<input name="submit" type="submit" value="SUBMIT">

</b>

</form>

<?php
}

else {

$first = $_POST['x'];
$last = $_POST['y'];
$phone = $_POST['z'];
$total = $_POST['t'];

$os = $_POST['o'];
$pro = $_POST['p'];
$mem = $_POST['m'];
$har = $_POST['h'];

$aos = explode(',',$os);
$apro = explode(',',$pro);
$amem = explode(',',$mem);
$ahar = explode(',',$har);

$OS = array(
'w7' => 'Windows 7',
'w10' => 'Windows 10',
'w8' => 'Windows 8.1',
'w11' => 'Windows 11'
);

$Proc = array(
'0' => 'Intel Core i3',
'200' => 'Intel Core i5',
'350' => 'Intel Core i7'
);

$Memory = array(
'2200' => '320 GB',
'1600' => '64 GB',
'500' => '32 GB',
'295' => '16 GB',
'0' => '8 GB'
);

$H_Drive = array(
'0' => '320 GB',
'100' => '500 GB',
'200' => '1000 GB',
'350' => '2000 GB'
);

$Comments = $_POST['a'];

$salesTax = $total * 0.05;
$purchaseTotal = $total + $salesTax;

echo "<b>WELCOME TO INFINITY STORES</b><br>";
echo "We provide following PC components<br>";

echo "<b>Some OS we have:</b><br>";
foreach($aos as $item)
echo $item."<br>";

echo "<b>Some processors we have:</b><br>";
foreach($apro as $item)
echo $item."<br>";

echo "<b>Some memory we have:</b><br>";
foreach($amem as $item)
echo $item."<br>";

echo "<b>Some hard drives we have:</b><br>";
foreach($ahar as $item)
echo $item."<br>";

echo "<br><b>Array Functions</b><br>";

echo "Minimum OS specification: ".min($OS)."<br>";
echo "Maximum OS specification: ".max($OS)."<br>";

/* shuffle copy of array */

$tempMemory = $Memory;
shuffle($tempMemory);

echo "Shuffled Memory: ";
echo "<pre>";
print_r($tempMemory);
echo "</pre>";

/* push new element */

array_push($OS,"Windows 10 Pro");

echo "<br><b>Thank you $first $last for using Infinity Stores.</b><br>";

echo "You have selected the following system:<br>";

echo "<strong>Base system</strong><br>";

echo "OS = ".$OS["w7"]."<br>";
echo "PROCESSOR = ".$Proc["0"]."<br>";
echo "MEMORY = ".$Memory["500"]."<br>";
echo "HARDDRIVE = ".$H_Drive["0"]."<br>";

echo "<strong>Total:</strong> $total <br>";
echo "<strong>Sales tax (5%):</strong> $salesTax <br>";
echo "<strong>Total Amount:</strong> $purchaseTotal <br>";

echo "<strong>Comments:</strong> $Comments <br>";

}

?>

</body>
</html>