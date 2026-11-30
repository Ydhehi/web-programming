<html>
<body>
<form method="get" action="">
name:<input type="name">
<button type="submit">send</button>
</form>
<?php
$name=$_GET['name']??'guest';
$age=(int)($_get['age']??0);
echo "hello,".htmlspecialchars($name);
?>
</body>
</html>