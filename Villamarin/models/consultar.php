<?php
include "conexion.php";
$ci = "";
if (isset($_GET['ci'])) {
    $ci = $_GET['ci'];
}
$consulta = mysqli_query($cn, "SELECT p.ci, p.nombres, a.titulo, a.dia, a.valor
    FROM registros r
    INNER JOIN participantes p ON r.ci = p.ci
    INNER JOIN actividades a ON r.cod_actividad = a.cod_actividad
    WHERE p.ci = '$ci'
    ORDER BY a.dia");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Consulta por cédula</title>
</head>
<body>
    <h1>Actividades de la cédula <?php echo $ci; ?></h1>

    <?php if (mysqli_num_rows($consulta) == 0) { ?>
    <p>Esa cédula no tiene inscripciones</p>
    <?php } else { ?>
    <table border="1">
        <tr>
            <th>Cédula</th>
            <th>Estudiante</th>
            <th>Evento</th>
            <th>Fecha del evento</th>
            <th>Costo</th>
        </tr>
        <?php while ($reg = mysqli_fetch_assoc($consulta)) { ?>
        <tr>
            <td><?php echo $reg['ci']; ?></td>
            <td><?php echo $reg['nombres']; ?></td>
            <td><?php echo $reg['titulo']; ?></td>
            <td><?php echo $reg['dia']; ?></td>
            <td><?php echo $reg['valor']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>

    <form method="get" action="busqueda.html">
        <button type="submit">Nueva búsqueda</button>
    </form>
    <form method="get" action="../index.html">
        <button type="submit">Regresar al inicio</button>
    </form>
</body>
</html>
