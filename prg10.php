<?php
$a=array("akshay"=>80,"pranav"=>60,"ladarsh"=>70,"sabhisek"=>75);
echo"<h1>array before sorting</h1><br>";
print_r($a);
echo"<br>";
asort($a);
echo"<br><h1> array after ascending sorting</h1><br>";
print_r($a);
echo"<br>";
Ksort($a);
echo"<br><h1> array after descending sorting</h1><br>";
print_r($a);
?>

