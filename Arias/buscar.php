<?php
include "conexion.php";
$cedula = "";
if (isset($_GET['cedula'])) {
    $cedula = $_GET['cedula'];
}
$resultado = mysqli_query($conexion, "SELECT estudiantes.cedula, estudiantes.nombre AS estudiante, eventos.nombre AS evento, eventos.fecha, eventos.costo
    FROM inscripciones
    INNER JOIN estudiantes ON inscripciones.cedula = estudiantes.cedula
    INNER JOIN eventos ON inscripciones.evento_id = eventos.id
    WHERE estudiantes.cedula = '$cedula'
    ORDER BY eventos.fecha");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buscar inscripciones</title>
</head>
<body>
    <h1>Inscripciones de <?php echo $cedula; ?></h1>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
    <p>No se encontraron inscripciones para esa cédula</p>
    <?php } else { ?>
    <table border="1">
        <tr>
            <th>Cédula</th>
            <th>Estudiante</th>
            <th>Evento</th>
            <th>Fecha del evento</th>
            <th>Costo</th>
        </tr>
        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo $fila['cedula']; ?></td>
            <td><?php echo $fila['estudiante']; ?></td>
            <td><?php echo $fila['evento']; ?></td>
            <td><?php echo $fila['fecha']; ?></td>
            <td><?php echo $fila['costo']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>

    <form method="get" action="index.php">
        <button type="submit">Volver</button>
    </form>
</body>
</html>
