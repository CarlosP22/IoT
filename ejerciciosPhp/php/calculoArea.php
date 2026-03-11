<?php
$figura;
$respuesta;

if (isset($_POST['areaRectan'])){
    $largo = $_POST['largo'];
    $ancho = $_POST['ancho'];
    $areaRectan = $largo * $ancho;
    $figura = 'Rectángulo';
    $respuesta = 'El área del rectángulo con largo '. $largo. ' y ancho '. $ancho. ' es igual a: '. $areaRectan; 
}

if (isset($_POST['areaTrian'])){
    $base = $_POST['base'];
    $altura = $_POST['altura'];
    $figura = 'Triángulo';
    $areaTrian = ($base * $altura) / 2;
    $respuesta = 'El área del triángulo con base '. $base. ' y altura '. $altura. ' es igual a: '. $areaTrian;
}

if (isset($_POST['areaCirculo'])){
    $radio = $_POST['radio'];
    $figura = 'Círculo';
    $areaCirculo = pi() * ($radio**2);
    $respuesta = 'El área del círculo con radio '. $radio. ' es igual a: '. $areaCirculo; 
}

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
        <p class="artTitle">Respuesta Calculadora Área <?php echo $figura?></p>
        <p><?php echo $respuesta ?></p>
        <br>
    </section>
</body>
</html>