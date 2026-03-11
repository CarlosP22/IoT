<?php
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $num3 = $_POST['num3'];

    $mayor = max($num1, $num2, $num3);
    $menor = min($num1, $num2, $num3);
    $promedio = ($num1 + $num2 + $num3) / 3;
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
        <p class="artTitle">Respuesta Cálculo Mayor, Menor y Promedio</p>
        <p>Números ingresados: <?php echo "$num1, $num2, $num3" ?></p>
        <p>Número mayor: <?php echo $mayor?></p>
        <p>Número menor: <?php echo $menor ?></p>
        <p>Promedio: <?php echo $promedio ?></p>
        <br>
    </section>
</body>
</html>