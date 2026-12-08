<?php
include "conexion.php";
$idDocente = isset($_GET['docente']) ? intval($_GET['docente']) : 0;
$idCurso = isset($_GET['curso']) ? intval($_GET['curso']) : 0;
$docente = buscarDocente($conexion, $idDocente);
$curso = buscarCurso($conexion, $idCurso, $idDocente);
$estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes WHERE curso_id = $idCurso ORDER BY nombre");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Reporte</title>
</head>
<body>
    <h1>Reporte de calificaciones</h1>
    <p>Docente: <?php echo $docente['nombre']; ?></p>
    <p>Curso: <?php echo $curso['nombre']; ?></p>
    <p><a href="cursos.php?docente=<?php echo $idDocente; ?>">Volver a mis cursos</a></p>

    <table border="1">
        <tr>
            <th>Estudiante</th>
            <th>Parcial 1</th>
            <th>Parcial 2</th>
            <th>Nota Final</th>
            <th>Estado</th>
        </tr>
        <?php while ($estudiante = mysqli_fetch_assoc($estudiantes)) { ?>
        <tr>
            <td><?php echo $estudiante['nombre']; ?></td>
            <?php if ($estudiante['parcial1'] === null || $estudiante['parcial2'] === null) { ?>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>SIN NOTAS</td>
            <?php } else { ?>
            <?php $notaFinal = $estudiante['parcial1'] + $estudiante['parcial2']; ?>
            <td><?php echo $estudiante['parcial1']; ?></td>
            <td><?php echo $estudiante['parcial2']; ?></td>
            <td><?php echo number_format($notaFinal, 2); ?></td>
            <td><?php echo obtenerEstado($notaFinal); ?></td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
