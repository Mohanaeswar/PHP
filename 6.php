<html>
<head>
<title>Student Marklist</title>
</head>

<body>

<u><h1 align="center">STUDENT MARKLIST</h1></u>

<?php
if (!isset($_POST["submit"])) {
?>

<form action="" method="post">

ENTER YOUR NAME:
<input type="text" name="x"/><br><br>

REGISTER NO:
<input type="number" name="regno"><br><br>

DOB:
<input name="dob" type="date"><br><br>

COURSE:
<select name="course">
<option value="BCA">BCA</option>
<option value="BSC">BSC</option>
<option value="BA">BA</option>
<option value="BCOM">BCOM</option>
<option value="MCA">MCA</option>
<option value="MBA">MBA</option>
</select><br><br>

SPECIFIC:
<select name="speci">
<option value="COMPUTER SCIENCE">COMPUTER SCIENCE</option>
<option value="ENGLISH">ENGLISH</option>
<option value="TAMIL">TAMIL</option>
<option value="MATHS">MATHS</option>
<option value="CHEMISTRY">CHEMISTRY</option>
<option value="PHYSICS">PHYSICS</option>
<option value="COMMERCE">COMMERCE</option>
</select><br><br>

ACTIVITIES:
<input type="checkbox" name="activity[]" value="NCC">NCC
<input type="checkbox" name="activity[]" value="NSS">NSS
<input type="checkbox" name="activity[]" value="Rotract">Rotract<br><br>

GENDER:
<input type="radio" name="gender" value="male">Male
<input type="radio" name="gender" value="female">Female
<input type="radio" name="gender" value="others">Others
<br><br>

<b>Enter Subject and Marks for Sem 1</b><br><br>

<input name="s[]" type="text"> :
<input name="m[]" type="number"><br><br>

<input name="s[]" type="text"> :
<input name="m[]" type="number"><br><br>

<input name="s[]" type="text"> :
<input name="m[]" type="number"><br><br>

<input name="s[]" type="text"> :
<input name="m[]" type="number"><br><br>

<b>Enter Subject and Marks for Sem 2</b><br><br>

<input name="s1[]" type="text"> :
<input name="m1[]" type="number"><br><br>

<input name="s1[]" type="text"> :
<input name="m1[]" type="number"><br><br>

<input name="s1[]" type="text"> :
<input name="m1[]" type="number"><br><br>

<input name="s1[]" type="text"> :
<input name="m1[]" type="number"><br><br>

<input type="submit" name="submit">

</form>

<?php
}

else{

$name = $_POST['x'];
$reg = $_POST['regno'];
$gender = $_POST['gender'];

echo "<b>Dwaraka Doss Goverdhan Doss Vaishnav College</b><br>";
echo "Arumbakkam<br><br>";

echo "Reg No: $reg<br>";
echo "Name: ".($gender=='male'?'Mr. ':'Ms. ').$name."<br>";
echo "DOB: ".$_POST['dob']."<br>";
echo "Course: ".$_POST['course']."<br>";
echo "Subject: ".$_POST['speci']."<br>";

echo "<br><b>Activities:</b><ul>";

if(isset($_POST['activity'])){
foreach($_POST['activity'] as $act)
echo "<li>$act</li>";
}

echo "</ul>";

/* SEMESTER 1 */

$s = $_POST['s'];
$m = $_POST['m'];

$tot=0;

echo "<b>Marks for Sem 1</b>";

echo "<table border=1>
<tr>
<th>Subject</th>
<th>Marks</th>
</tr>";

for($i=0;$i<4;$i++){

echo "<tr>
<td>".$s[$i]."</td>
<td>".$m[$i]."</td>
</tr>";

$tot += $m[$i];
}

echo "</table>";

$avg=$tot/4;

echo "Total: $tot<br>";
echo "Average: $avg<br>";

if($avg>80)
$g='A';
elseif($avg>60)
$g='B';
elseif($avg>40)
$g='C';
else
$g='D';

echo "Grade: $g<br>";

/* SEMESTER 2 */

$s1 = $_POST['s1'];
$m1 = $_POST['m1'];

$tot1=0;

echo "<br><b>Marks for Sem 2</b>";

echo "<table border=1>
<tr>
<th>Subject</th>
<th>Marks</th>
</tr>";

for($i=0;$i<4;$i++){

echo "<tr>
<td>".$s1[$i]."</td>
<td>".$m1[$i]."</td>
</tr>";

$tot1 += $m1[$i];
}

echo "</table>";

$avg1=$tot1/4;

echo "Total: $tot1<br>";
echo "Average: $avg1<br>";

if($avg1>80)
$g1='A';
elseif($avg1>60)
$g1='B';
elseif($avg1>40)
$g1='C';
else
$g1='D';

echo "Grade: $g1";

}
?>

</body>
</html>