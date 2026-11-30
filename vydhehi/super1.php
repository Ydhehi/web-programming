<?php
$name=$_GET['name']??'guest';
$age=(int)($_GET['age']??0);
echo "hello,".$name;
echo '<a href="sup1.HTML"><br>enter another name</a>';
?>