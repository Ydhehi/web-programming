<html>
<head>
<title>CRICKET PLAYERS</title>
</head>
<body>
<h2>list of Indian cricket playrs</h2>
<?php
$players=array("VIRAT KOHLI","ROHIT SHARMA","SACHIN TENDULKAR","SANJU SAMSON");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl.No</th>";
echo "<th>Player name</th>";
echo "</tr>";

for($i=0;$i<count($players);$i++)
{
	echo "<tr>";
	echo "<td>".($i+1)."</td>";
	echo "<td>".$players[$i]."</td>";
	echo "</tr>";
}
echo "</table>";
?>
</body>
</html>

