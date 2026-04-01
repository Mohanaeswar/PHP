<html>
<head>
<title>FILE MANIPULATION</title>
</head>

<body>

<u><h1 align="center">FILE MANIPULATION</h1></u>

<?php

error_reporting(0);

/* CREATE FILE */

if($myfile = fopen("test.txt","w+"))
echo "Test file created<br>";
else
die("Unable to open file");

/* WRITE INTO FILE */

$data = "Hi I am Mohanaeswar G";

fwrite($myfile,$data);

fclose($myfile);

/* APPEND DATA */

$myfile = fopen("test.txt","a+") or die("Unable to open file");

$data = " From DG Vaishnav College";

fwrite($myfile,$data);

echo "Writing is done successfully<br>";

echo "<br><b>File Details:</b>";

echo "<br>File size: ".filesize("test.txt")." bytes";

/* READ FILE */

$script = file_get_contents("test.txt");

echo "<br><b>Content of file:</b><br>".$script;

/* WORD COUNT */

echo "<br>Word count in file: ".str_word_count($script);

/* FILE EXISTS */

echo "<br>Checking whether file exists: ".(file_exists("test.txt")?"True":"False");

/* REAL PATH */

echo "<br>Real path of file: ".realpath("test.txt");

/* PATH INFO */

echo "<br>Path information:<br>";
print_r(pathinfo("test.txt"));

/* CREATE OTHER FILES */

$file2 = fopen("test2.txt","w+") or die("Unable to open file");
echo "<br>Test2 file created";

$file3 = fopen("test3.txt","w+") or die("Unable to open file");
echo "<br>Test3 file created";

/* COPY FILE */

copy("test.txt","test2.txt");
echo "<br>File copied successfully";

/* RENAME FILE */

if(rename("test3.txt","test3new.txt"))
echo "<br>File renamed successfully";
else
echo "<br>File cannot be renamed";

/* FILE PERMISSIONS */

echo "<br>Is file readable?: ".(is_readable("test2.txt")?"true":"false");

echo "<br>Is file writable?: ".(is_writable("test2.txt")?"true":"false");

echo "<br>Is file executable?: ".(is_executable("test2.txt")?"true":"false");

/* READ USING LOOP */

$out = fopen("test.txt","r");

echo "<br><br><b>Reading file line by line:</b><br>";

while(!feof($out)){
echo fgets($out)."<br>";
}

fclose($out);

/* DELETE FILE */

if(unlink("test2.txt"))
echo "<br>test2 file deleted successfully";
else
echo "<br>Cannot delete file";

?>

</body>
</html>