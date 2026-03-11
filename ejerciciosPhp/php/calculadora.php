<?php
    $numero1=$_POST['numero1'];
    $numero2=$_POST['numero2'];
    $operacion = $_POST['operacionCalculadora'];
    $respuesta;


    
    

    switch ($operacion){
        case 'suma':
            $suma = $numero1 + $numero2;
            $respuesta = 'La suma entre '.  $numero1. ' + '. $numero2. ' es igual a: '. $suma;
            break;
        case 'resta':
            $resta = $numero1 - $numero2;
            $respuesta = 'La resta de '. $numero1. ' - '. $numero2. ' es igual a: '. $resta;
            break;
        case 'multiplicacion':
            $multiplicacion = $numero1 * $numero2;
            $respuesta =  'La multiplicación entre '. $numero1. ' * '. $numero2. ' es igual a: '. $multiplicacion;
            break;
        case 'division':
            if($numero2 == 0){
                $respuesta =  'La division entre '. $numero1. ' / '. $numero2. ' no es posible';
            }else{
                $division = $numero1 / $numero2;
                $respuesta =  'La division de '. $numero1. ' / '. $numero2. ' es igual a:'. $division;
            }
            break;
        case 'promedio':
            $promedio = ($numero1 + $numero2)/2;
            $respuesta =  'El promedio de '. $numero1. ' + '. $numero2. ' / 2  es igual a: '. $promedio;
            break;
        case 'porcentaje':
            $porcentaje = $numero1 * ($numero2/100);
            $respuesta =  'El '. $numero2. ' % de '. $numero1. ' es: '. $porcentaje;
            break;
        case 'cuadrado':
            $cuadrado = $numero1 ** 2;
            $respuesta = 'El cuadrado del número '. $numero1. ' es: '. $cuadrado;
            break;
        case 'raiz':
            $raiz = $numero1 ** (1/$numero2);
            $respuesta = 'La raiz '. $numero2. ' de '. $numero1. ' es: '. $raiz;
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
        <p class="artTitle">Respuesta Calculadora</p>
        <p>El primer número ingresado es: <?php echo $numero1 ?></p><br>
        <p>El segundo número ingresado es: <?php echo $numero2 ?></p><br>
        <p><?php echo $respuesta ?></p>
        <br>
    </section>
</body>
</html>
