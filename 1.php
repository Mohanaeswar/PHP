<html>
<head>
<Title>variables</Title>
</head>
<body>
<?php
echo "<b>Variables are: a,b,tot</b>";
$a=45;
$b=105.5;
$tot=$a+$b;
echo "<br> Sum is ",$tot;
echo "<br> <b>var_dump($a)</b> ";
var_dump($a);
echo "<br>";
echo "<b>print_r($b) </b></br>";
print_r($b);
$bvalue=true;
echo "<br><br><b> gettype(bvalue) </b> ",gettype($bvalue);
echo "<br><br><b> gettype(tot) </b>",gettype($tot);
$tot="total";
${$tot}="$a+$b";
echo "<br><br> Dynamic Naming ",' $total ',$total,"<br>";
unset($a);
echo gettype($a);
define("cat",3); //Constants
echo "<br><br>Constant cat has value 3";
echo "<br><br>cat=", cat;
?></body>
</html>