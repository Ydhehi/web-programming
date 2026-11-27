<!doctype html>
<html>
<head>
<title> student names</title>
</head>
<body>
<h2>STUDENT NAMES</h2>

<?php
$name=["anu","john","miya","arun"];
$t=$name;
echo "<h3> Displaying names </h3>";
print_r($name);
echo "<br><br>";

echo "<h3>sortring in ascending order </h3>";
asort($name);
print_r($name);
echo "<br><br>";

echo "<h3>sortring in descending order </h3>";
arsort($name);
print_r($name);
echo "<br><br>";
?>

</body>
</html>