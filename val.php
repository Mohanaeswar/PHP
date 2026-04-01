<html>
<head>

<style>
.error{
color:red;
}
</style>

<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/5.0/css/bootstrap.min.css">

</head>

<body>

<u><h1 align="center">VALIDATION</h1></u>

<?php

$a = $b = $c = $d = 1;

$name = $email = $p = $cp = $ph = "";

$nameErr = $emailErr = $pErr = $cpErr = $phErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = $_POST["name"];
$email = $_POST["email"];
$p = $_POST["p"];
$cp = $_POST["cp"];
$ph = $_POST["ph"];

/* NAME */

if (empty($name)) {
$nameErr = "Name is required";
}
else if (!preg_match("/^[a-zA-Z ]*$/",$name)) {
$nameErr = "Only letters allowed";
}
else{
$a = 0;
}

/* EMAIL */

if (empty($email)) {
$emailErr = "Email is required";
}
else if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
$emailErr = "Invalid email";
}
else{
$b = 0;
}

/* PASSWORD */

if ($p == ""){
$pErr = "Enter password";
}

if ($cp == ""){
$cpErr = "Confirm password";
}
else if ($p != $cp){
$cpErr = "Passwords do not match";
}
else{
$c = 0;
}

/* PHONE */

if (empty($ph)){
$phErr = "Phone required";
}
else if (strlen($ph) != 10){
$phErr = "Phone must be 10 digits";
}
else{
$d = 0;
}

}
?>

<h2 align="center">PERSONAL DETAILS USING VALIDATION</h2>

<p><span class="error">* required field</span></p>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

<table cellpadding="8">

<tr>
<td>NAME</td>
<td><input type="text" name="name" value="<?php echo $name ?>"></td>
<td><span class="error">* <?php echo $nameErr; ?></span></td>
</tr>

<tr>
<td>EMAIL</td>
<td><input type="text" name="email" value="<?php echo $email ?>"></td>
<td><span class="error">* <?php echo $emailErr; ?></span></td>
</tr>

<tr>
<td>PASSWORD</td>
<td><input type="password" name="p"></td>
<td><span class="error">* <?php echo $pErr; ?></span></td>
</tr>

<tr>
<td>CONFIRM PASSWORD</td>
<td><input type="password" name="cp"></td>
<td><span class="error">* <?php echo $cpErr; ?></span></td>
</tr>

<tr>
<td>PHONE</td>
<td><input type="text" name="ph" value="<?php echo $ph ?>"></td>
<td><span class="error">* <?php echo $phErr; ?></span></td>
</tr>

</table>

<br>

<input type="submit" class="btn btn-primary" value="Submit">

</form>

<?php

if($a==0 && $b==0 && $c==0 && $d==0){
?>

<script>

var name="<?php echo $name ?>";
var email="<?php echo $email ?>";
var pass="<?php echo $p ?>";
var ph="<?php echo $ph ?>";

window.location.href="val2.php?name="+name+"&email="+email+"&password="+pass+"&phno="+ph;

</script>

<?php
}
?>

</body>
</html>