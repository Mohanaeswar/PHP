<html>
<head>
<title>CLASSES</title>
</head>

<body>

<u><h1 align="center">CLASSES</h1></u>

<?php

class vehicle{

public $speed;
public $clr;
public $comp;

function __construct($s=0,$c="red",$cmp="honda"){

$this->speed = $s;
$this->clr = $c;
$this->comp = $cmp;

echo "<br><b>Welcome to Drive Simulator</b><br>";
echo "Company of the vehicle is : ".$this->comp."<br>";
echo "Color of the vehicle is : ".$this->clr."<br>";

}

function __destruct(){

echo "<b>***Thanks for visiting***</b><br>";

}

public function accelerate(){

$this->speed = $this->speed + 10;

echo "***Accelerating the vehicle...<br>";
echo "Speed is : ".$this->speed."<br>";

}

public function brake(){

$this->speed = max(0,$this->speed - 10);

echo "***Applying brake...<br>";
echo "Speed is : ".$this->speed."<br>";

}

}

class two_wheeler extends vehicle{

public $gear;

function __construct($s=20,$c="grey",$cmp="honda",$g=0){

parent::__construct($s,$c,$cmp);

$this->gear = $g;

echo $this->gear ? "With gear" : "Without gear";

echo "<br>Bike starting at initial speed : ".$this->speed."<br>";

}

}

$d = new two_wheeler(40,"blue","hero",1);

$d->accelerate();
$d->accelerate();
$d->brake();

echo "Bike1 is stopped<br>";

unset($d);

$e = new two_wheeler;

$e->accelerate();
$e->accelerate();
$e->brake();

echo "Bike2 is stopped<br>";

?>

</body>
</html>