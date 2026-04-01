<html>
<head>
<title>Display Employee Details</title>
</head>

<body>

<?php include 'css.php'; ?>

<form method="POST" action="">

Enter employee number :
<input type="text" name="enum"><br><br>

<input name="select" type="radio" value="single" checked>Selected
<input name="select" type="radio" value="all">Everything

<br><br>

<input type="submit" class="a" name="submit" value="Display">

</form>

<?php

if(isset($_POST["submit"])) {

$e=$_POST['enum'];

$conn=new mysqli("localhost","root","","record_work");

if($conn->connect_error)
die("Connection failed: ".$conn->connect_error);

/* SELECT QUERY */

if($_POST['select']=="single")
$sql="SELECT * FROM emp WHERE empid=$e";
else
$sql="SELECT * FROM emp";

$result=$conn->query($sql);

if($result->num_rows>0){

echo "<table border=1>";

echo "<tr>
<th>EMPID</th>
<th>NAME</th>
<th>DOB</th>
<th>GENDER</th>
<th>DESIGNATION</th>
<th>EXPERIENCE</th>
<th>SALARY</th>
</tr>";

while($row=$result->fetch_assoc()){

echo "<tr>
<td>".$row['empid']."</td>
<td>".$row['Name']."</td>
<td>".$row['Dob']."</td>
<td>".$row['Gender']."</td>
<td>".$row['Desg']."</td>
<td>".$row['exp']."</td>
<td>".$row['sal']."</td>
</tr>";

}

echo "</table>";

}

else
echo "No such employee exists";

$conn->close();

}

?>

<br><br>

<center>
<a href="EmpDb.php">Insert another employee</a>
</center>

</body>
</html>