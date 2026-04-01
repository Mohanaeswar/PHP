<html>
<head>

<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/5.0/css/bootstrap.min.css">

</head>

<body>

<h1 align="center" style="text-decoration: underline;">
PERSONAL DETAILS USING VALIDATION
</h1>

<br><br>

<table class="table table-bordered table-hover" style="width:400px">

<tr>
<th class="bg-primary text-white">Field</th>
<th class="bg-primary text-white">Value</th>
</tr>

<tr>
<td>Name</td>
<td><?php echo $_REQUEST["name"]; ?></td>
</tr>

<tr>
<td>Email</td>
<td><?php echo $_REQUEST["email"]; ?></td>
</tr>

<tr>
<td>Password</td>
<td><?php echo $_REQUEST["password"]; ?></td>
</tr>

<tr>
<td>Phone Number</td>
<td><?php echo $_REQUEST["phno"]; ?></td>
</tr>

</table>

</body>
</html>