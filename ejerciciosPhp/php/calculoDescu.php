<?php
    $valorCompra = $_POST['valorCompra'];
    $descuento = $_POST['descuento'];

    $valorDescu = $valorCompra*($descuento/100);
    $totalCompra = $valorCompra - $valorDescu;

    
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
        <h1 class="artTitle">Respuesta Cálculo de Descuentos</h1>
        <p>Valor de la compra sin descuento: <?php echo $valorCompra ?></p>
        <p>Porcentaje de descuento aplicado: <?php echo $descuento ?></p>
        <p>Valor del descuento: <?php echo $valorDescu ?></p>
        <p>Total a pagar: <?php echo $totalCompra ?></p>
        <br>
    </section>
</body>
</html>