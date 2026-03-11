<?php
    $valorMedida=$_POST['valorMedida'];
    $medidaConver = $_POST['medidaConver'];
    $respuesta;


    
    

    switch ($medidaConver){
        case 'cm':
            $cmConver = $valorMedida/100;
            $respuesta = $valorMedida. ' cm es igual a '. $cmConver. ' m';
            break;
        case 'm':
            $mConver = $valorMedida/1000;
            $respuesta = $valorMedida. ' m es igual a '. $mConver. ' km';
            break;
        case 'g':
            $gConver = $valorMedida/100;
            $respuesta = $valorMedida. ' g es igual a '. $gConver. ' kg';
            break;
        case 'L':
            $lConver = $valorMedida*1000;
            $respuesta = $valorMedida. ' L es igual a '. $lConver. ' ml';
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
        <p class="artTitle">Respuesta Calculadora Conversiones</p>
        <p><?php echo $respuesta ?></p>
        <br>
    </section>
</body>
</html>
