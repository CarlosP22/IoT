<?php
    $nota1 = $_POST['nota1'];
    $nota2 = $_POST['nota2'];
    $nota3 = $_POST['nota3'];
    $nota4 = $_POST['nota4'];
    $promedio = ($nota1 + $nota2 + $nota3 + $nota4)/4;
    $respuesta;

    if($promedio>=60){
        $respuesta = 'Su notá final es: '. $promedio. "<br>Aprueba la materia.";
    }else{
        $respuesta = 'Su notá final es: '. $promedio. "<br>No aprueba la materia.";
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
        <p class="artTitle">Respuesta Calculadora Notas Promedio</p>
        <p>Notas ingresadas:</p>
        <p>Nota 1: <?php echo $nota1 ?></p>
        <p>Nota 2: <?php echo $nota2 ?></p>
        <p>Nota 3: <?php echo $nota3 ?></p>
        <p>Nota 4: <?php echo $nota4 ?></p>
        <p><?php echo $respuesta ?></p>
        <br>
    </section>
</body>
</html>