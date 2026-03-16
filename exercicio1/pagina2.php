<?php 
 $peso = $_POST["peso"];
 $altura = $_POST["altura"];
 $resultadoimc = $peso / ($altura * $altura);
 round($resultadoimc, 2);

 if ($resultadoimc < 16) {
    echo "Classificação: Magreza grau III";
}
else if ($resultadoimc >= 16 && $resultadoimc <= 16.9) {
    echo "Classificação: Magreza grau II";
}
else if ($resultadoimc >= 17 && $resultadoimc <= 18.4) {
    echo "Classificação: Magreza grau I";
}
else if ($resultadoimc >= 18.5 && $resultadoimc <= 24.9) {
    echo "Classificação: Eutrofia";
}
else if ($resultadoimc >= 25 && $resultadoimc <= 29.9) {
    echo "Classificação: Pré-obesidade";
}
else if ($resultadoimc >= 30 && $resultadoimc <= 34.9) {
    echo "Classificação: Obesidade moderada (grau I)";
}
else if ($resultadoimc >= 35 && $resultadoimc <= 39.9) {
    echo "Classificação: Obesidade severa (grau II)";
}
else if ($resultadoimc >= 40) { 
    echo "Classificação: Obesidade muito severa (grau III)";
}
?>