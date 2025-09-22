<?php
$x = $_GET['num1'] ?? null;
$y = $_GET['num2'] ?? null;

if ($x === null || $y === null) {
    echo "Por favor, forneça dois números na URL (ex: exer4.php?num1=22&num2=7).";
} else {
    echo "<h2>Comparação entre $x e $y</h2>";

    if ($x > $y) {
        echo "$x é maior que $y<br>";
    }
    
    if ($x < $y) {
        echo "$x é menor que $y<br>";
    }

    if ($x >= $y) {
        echo "$x é maior que ou igual a $y<br>";
    }
    
    if ($x <= $y) {
        echo "$x é menor que ou igual a $y<br>";
    }

    if ($x == $y) {
        echo "$x é igual a $y<br>";
    }
    
    if ($x != $y) {
        echo "$x é diferente de $y (usando !=)<br>";
    }

    if ($x <> $y) {
        echo "$x é diferente de $y (usando <>)<br>";
    }

    if ($x === $y) {
        echo "$x é idêntico a $y<br>";
    } else {
        echo "$x não é idêntico a $y<br>";
    }

    if ($x !== $y) {
        echo "$x não é idêntico a $y<br>";
    }

    $resultadoEspaconave = $x <=> $y;
    if ($resultadoEspaconave === 0) {
        echo "$x é igual a $y (resultado do operador espaçonave é 0)<br>";
    } elseif ($resultadoEspaconave === 1) {
        echo "$x é maior que $y (resultado do operador espaçonave é 1)<br>";
    } else {
        echo "$x é menor que $y (resultado do operador espaçonave é -1)<br>";
    }
}
?>