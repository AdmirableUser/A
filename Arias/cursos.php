<?php
include "conexion.php";
$idDocente = isset($_GET['docente']) ? intval($_GET['docente']) : 0;
$docente = buscarDocente($conexion, $idDocente);
$cursos = mysqli_query($conexion, "SELECT * FROM cursos WHERE docente_id = $idDocente");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Mis cursos</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $docente['nombre']; ?></h1>
    <p><a href="index.php">Cerrar sesión</a></p>

    <h2>Mis cursos</h2>
    <table border="1">
        <tr>
            <th>Curso</th>
            <th>Opciones</th>
        </tr>
        <?php while ($curso = mysqli_fetch_assoc($cursos)) { ?>
        <tr>
            <td><?php echo $curso['nombre']; ?></td>
            <td>
                <a href="notas.php?docente=<?php echo $idDocente; ?>&curso=<?php echo $curso['id']; ?>">Registrar notas</a>
                |
                <a href="reporte.php?docente=<?php echo $idDocente; ?>&curso=<?php echo $curso['id']; ?>">Ver reporte</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="resumen.php?docente=<?php echo $idDocente; ?>">Ver resumen por curso</a></p>
</body>
</html>
