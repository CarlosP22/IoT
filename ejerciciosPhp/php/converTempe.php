<?php
    $valorTemp = $_POST['valorTemp'];
    $opcionTemp = $_POST['opcionTemp'];
    $respuesta;


    
    

    switch ($opcionTemp){
        case 'F':
            $converF = ($valorTemp * 1.8) + 32;
            $respuesta = $valorTemp. ' grados Celsius (°C) son igual a '. $converF. ' grados Fahrenheit (°F)';
            break;
        case 'K':
            $converK = $valorTemp + 273.15;
            $respuesta = $valorTemp. ' grados Celsius (°C) son igual a '. $converK. ' grados Kelvin (°K)';
            break;
        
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
        <p class="artTitle">Respuesta Conversor Temperatura</p>
        <p><?php echo $respuesta ?></p>
        <br>
    </section>
</body>
</html>