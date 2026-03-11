<?php
    $valorCop = $_POST['valorCop'];
    $tasaUsd = 0.00027;
    $tasaEur= 0.00023;
    $tasaMxn= 0.0047;

    $totalUsd = $valorCop*$tasaUsd;
    $totalEur = $valorCop*$tasaEur;
    $totalMxn = $valorCop*$tasaMxn;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/estilos.css">
    <title>Ejercicios</title>
</head>
<nav>
    <a href="../index.html">Volver</a>
</nav>
<body>
    <section>
        <h1 class="artTitle">Respuesta Conversor de Monedas</h1>
        <p>Valor COP ingresado: $ <?php echo $valorCop ?></p>
        <p>Corresponde internacionalmente a:</p>
        <p>USD: $<?php echo $totalUsd?> dolares</p>
        <p>EUR: $<?php echo $totalEur ?> euros</p>
        <p>MXN: $<?php echo $totalMxn ?> pesos mexicanos</p>
        <br>
    </section>
</body>
</html>