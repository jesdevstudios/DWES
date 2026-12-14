<?php
$a = 7;
$b = 2;

// suma
echo "$a + $b = ", $a + $b, "<br>";

// resta
echo "$a - $b = ", $a - $b, "<br>";

// multiplicación
echo "$a * $b = ", $a * $b, "<br>";

// división
echo "$a / $b = ", $a / $b, "<br>";

// exponencial
echo "$a ** $b = ", $a ** $b, "<br>";

// contrario
echo "Contrario de a: ", -$a, "<br>";

// preincremento
echo "Preincremento de a: ", ++$a, "<br>";

// predecremento
echo "Predecremento de a: ", --$a, "<br>";

// postincremento
echo "Postincremento de a: ", $a++, "<br>";

// postdecremento
echo "Postdecremento de a: ", $a--, "<br>";

// comparación
echo "Compara $a == $b : ", ($a == $b) ? "Verdadero" : "Falso", "<br>";
echo "Compara $a != $b : ", ($a != $b) ? "Verdadero" : "Falso", "<br>";
echo "Compara $a > $b  : ", ($a > $b)  ? "Verdadero" : "Falso", "<br>";
echo "Compara $a < $b  : ", ($a < $b)  ? "Falso" : "Verdadero", "<br>";
echo "Compara $a >= $b : ", ($a >= $b) ? "Verdadero" : "Falso", "<br>";
