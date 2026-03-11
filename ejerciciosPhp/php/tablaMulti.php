<?php
    $numTabla = $_POST['numTabla'];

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
        <p class="artTitle">Respuesta Tabla de Multiplicación</p>
        <table>
            <tr>
                <th>Operación</th>
                <th>Resultado</th>
            </tr>
            <?php
            // Ciclo para generar las filas del 1 al 10
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $numTabla * $i;
                echo "<tr><td>$numTabla x $i</td>";
                echo "<td>$resultado</td></tr>";
            }
            ?>
        </table>
    </section>
</body>
</html>