<html>
<head>
<title>Session</title>

<?php
session_start();
?>

</head>

<body>

<h2>SESSION</h2>
<hr>

<form method="post" action="">

Enter name of the SESSION Variable :
<input name="sname" type="text"><br><br>

Enter value of the SESSION Variable :
<input name="svalue" type="text"><br><br>

Choose:

<input type="hidden" name="h1">

<input type="submit" value="Create"
onclick="document.forms[0].h1.value=1">

<input type="submit" value="Update"
onclick="document.forms[0].h1.value=2">

<input type="submit" value="Display"
onclick="document.forms[0].h1.value=3">

<input type="submit" value="Delete"
onclick="document.forms[0].h1.value=4">

</form>

<hr>

<?php

if(isset($_POST['h1'])){

$sname = $_POST['sname'];
$svalue = $_POST['svalue'];
$c = $_POST['h1'];

$bool = isset($_SESSION[$sname]);

switch($c){

case 1:

if($bool)
echo "Session $sname already exists";

else{
$_SESSION[$sname] = $svalue;
echo "Session $sname created with value $svalue successfully";
}

break;

case 2:

if(!$bool)
echo "Session $sname has not been set";

else{
$_SESSION[$sname] = $svalue;
echo "Session $sname updated with value $svalue successfully";
}

break;

case 3:

if(count($_SESSION)==0)
echo "No sessions have been set";

else{
foreach($_SESSION as $a=>$b)
echo "SESSION $a has value $b <br>";
}

break;

case 4:

if($sname==""){
session_unset();
echo "All session variables deleted successfully";
}

else{
unset($_SESSION[$sname]);
echo "Session $sname deleted successfully";
}

break;

}

}

?>

</body>
</html>