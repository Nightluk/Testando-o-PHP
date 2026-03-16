<?php 
$number = $_POST["numero"];
echo "Tabuada do ".$number."<br>";
for ($i = 1; $i < 11; $i++) {
echo $number." x ".$i." = ".($number*$i)."<br>";
}
?>