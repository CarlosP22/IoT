<?php
    $capital = $_POST['capital'];
    $tasa = $_POST['tasa'];
    $tiempo = $_POST['tiempo'];

    $interes = ($capital * $tasa * $tiempo) / 100;
    
    $total = $capital + $interes;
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
        <p>Capital inicial: $ <?php echo $capital ?></p>
        <p>Tasa: <?php echo $tasa?></p>
        <p>Tiempo: $<?php echo $tiempo?></p>
        <p>Interes simple: $<?php echo $interes ?> cop</p>
        <p>Total a pagar: $<?php echo $total ?> cop</p>
        <br>
    </section>
</body>
</html>