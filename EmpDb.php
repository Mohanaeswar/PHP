<html>
<head>
<title>Employee</title>
</head>

<body>

<hr>
<center>EMPLOYEE PAYROLL</center>
<hr>

<?php include 'css.php'; ?>

<?php

if(!isset($_POST['submit'])){

?>

<form action="" method="post">

<table>

<caption>Personal Information</caption>

<tr>
<td>Employee ID</td>
<td>: <input name="empid" type="text" required></td>
</tr>

<tr>
<td>Employee Name</td>
<td>: <input name="name" type="text" required></td>
</tr>

<tr>
<td>DOB</td>
<td>: <input name="dob" type="date" required></td>
</tr>

<tr>
<td>Gender</td>
<td>
<input name="gender" type="radio" value="male" checked> Male
<input name="gender" type="radio" value="female"> Female
</td>
</tr>

<tr>
<td>Designation</td>
<td>
<select name="desg" required>
<option selected>Supervisor</option>
<option>Labour</option>
<option>Manager</option>
</select>
</td>
</tr>

<tr>
<td>Experience</td>
<td>: <input name="exp" type="text" required></td>
</tr>

<tr>
<td>Salary</td>
<td>: <input name="sal" type="text" required></td>
</tr>

</table>

<br>

<center>
<input type="submit" class="a" name="submit" value="Insert Record">
</center>

</form>

<hr>

<?php
}

else{

$empid=$_POST['empid'];
$name=$_POST['name'];
$dob=$_POST['dob'];
$gender=$_POST['gender'];
$desg=$_POST['desg'];
$exp=$_POST['exp'];
$sal=$_POST['sal'];

$conn=new mysqli("localhost","root","","record_work");

if($conn->connect_error)
die("Connection failed: ".$conn->connect_error);

/* CREATE TABLE */

$sql="CREATE TABLE IF NOT EXISTS emp(
empid INT(6),
Name VARCHAR(20),
Dob VARCHAR(15),
Gender VARCHAR(10),
Desg VARCHAR(20),
exp INT(2),
sal INT(6)
)";

$conn->query($sql);

echo "Table ready<br>";

/* INSERT RECORD */

$sql="INSERT INTO emp VALUES
($empid,'$name','$dob','$gender','$desg',$exp,$sal)";

echo "<br>Adding new record...";

if($conn->query($sql)==TRUE)
echo "<br>New record added successfully";
else
echo "Error inserting record ".$conn->error;

$conn->close();

echo "<br><br><a href='EmpDb.php'>Insert another employee</a>";
echo "<br><a href='display.php'>Display employee details</a>";

}

?>

<center>
<a href="display.php">See details of employee</a>
</center>

</body>
</html>