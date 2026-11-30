<html>
<head>
<title>student details</title>
</head>
<body>
<h2>list of student details</h2>
<?php
$students=array("ANU","ARUN","AJAY","SANJU");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl.No</th>";
echo "<th>Student name</th>";
echo "</tr>";

for($i=0;$i<count($students);$i++)
{
	echo "<tr>";
	echo "<td>".($i+1)."</td>";
	echo "<td>".$students[$i]."</td>";
	echo "</tr>";
}
echo "</table>";
?>
</body>
</html>

