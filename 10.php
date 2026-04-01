<?php

if(isset($_POST['h1'])){

$cname = $_POST['cname'];
$cvalue = $_POST['cvalue'];
$c = $_POST['h1'];

$bool = isset($_COOKIE[$cname]);

switch($c){

case 1:

if($bool)
$msg = "Cookie $cname already exists";

else{
setcookie($cname,$cvalue,time()+3600);
$msg = "Cookie $cname created with value $cvalue";
}

break;

case 2:

if(!$bool)
$msg = "Cookie $cname not found";

else{
setcookie($cname,$cvalue,time()+3600);
$msg = "Cookie $cname updated with value $cvalue";
}

break;

case 3:

if(!$bool)
$msg = "Cookie $cname not found";

else{
setcookie($cname,"",time()-3600);
$msg = "Cookie $cname deleted successfully";
}

break;

case 4:

$msg = "";

if(count($_COOKIE)==0)
$msg = "No cookies are set";

else{
foreach($_COOKIE as $a=>$b)
$msg .= "Cookie $a has value $b <br>";
}

break;

}

}

?>

<html>

<head>
<title>Cookies</title>
</head>

<body>

<h2>COOKIES</h2>
<hr>

<form method="post" action="">

Enter name of cookie:
<input name="cname" type="text"><br><br>

Enter value of cookie:
<input name="cvalue" type="text"><br><br>

<input type="hidden" name="h1">

<input type="submit" value="Create"
onclick="document.forms[0].h1.value=1">

<input type="submit" value="Update"
onclick="document.forms[0].h1.value=2">

<input type="submit" value="Delete"
onclick="document.forms[0].h1.value=3">

<input type="submit" value="Display"
onclick="document.forms[0].h1.value=4">

</form>

<hr>

<?php
if(isset($msg))
echo $msg;
?>

</body>
</html>