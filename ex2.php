<?php
$capital = $_GET['capital'] ?? 0;
$taxa = ($_GET['taxa'] ?? 0) / 100;
$tempoTotal = $_GET['tempo'] ?? 0;

if ($capital > 0 && $taxa > 0 && $tempoTotal > 0):
?>
<!DOCTYPE html>
<html>
<head>
    <title>Juros Simples</title>
    <style>
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>

<h2>Juros Simples e Montante</h2>
<p>Capital: <?= $capital ?></p>
<p>Taxa: <?= ($_GET['taxa'] ?? 0) ?>%</p>
<p>Tempo: <?= $tempoTotal ?></p>

<table>
    <tr>
        <th>Tempo</th>
        <th>Montante</th>
        <th>Juro</th>
    </tr>
    <?php
    $montante = $capital;
    $juroTotal = 0;
    $tempo = 0;
    ?>
    <tr>
        <td><?= $tempo ?></td>
        <td><?= number_format($montante, 2, ',', '.') ?></td>
        <td><?= number_format($juroTotal, 2, ',', '.') ?></td>
    </tr>
    <?php
    while ($tempo < $tempoTotal):
        $tempo++;
        $juroPeriodo = $capital * $taxa;
        $juroTotal += $juroPeriodo;
        $montante += $juroPeriodo;
    ?>
    <tr>
        <td><?= $tempo ?></td>
        <td><?= number_format($montante, 2, ',', '.') ?></td>
        <td><?= number_format($juroTotal, 2, ',', '.') ?></td>
    </tr>
    <?php
    endwhile;
    ?>
</table>
</body>
</html>
<?php
else:
    echo "Por favor, forneça o capital, a taxa e o tempo na URL (ex: exer5.php?capital=600&taxa=12&tempo=5).";
endif;
?>