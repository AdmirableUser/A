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
    <title>Innovatec - Resumen</title>
</head>
<body>
    <h1>Resumen estadístico por curso</h1>
    <p>Docente: <?php echo $docente['nombre']; ?></p>
    <p><a href="cursos.php?docente=<?php echo $idDocente; ?>">Volver a mis cursos</a></p>

    <table border="1">
        <tr>
            <th>Curso</th>
            <th>Aprobados</th>
            <th>Supletorio</th>
            <th>Reprobados</th>
        </tr>
        <?php while ($curso = mysqli_fetch_assoc($cursos)) { ?>
        <?php
            $aprobados = 0;
            $supletorio = 0;
            $reprobados = 0;
            $estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes WHERE curso_id = " . $curso['id'] . " AND parcial1 IS NOT NULL AND parcial2 IS NOT NULL");
            while ($estudiante = mysqli_fetch_assoc($estudiantes)) {
                $estado = obtenerEstado($estudiante['parcial1'] + $estudiante['parcial2']);
                if ($estado == "APROBADO") {
                    $aprobados++;
                } elseif ($estado == "SUPLETORIO") {
                    $supletorio++;
                } else {
                    $reprobados++;
                }
            }
        ?>
        <tr>
            <td><?php echo $curso['nombre']; ?></td>
            <td><?php echo $aprobados; ?></td>
            <td><?php echo $supletorio; ?></td>
            <td><?php echo $reprobados; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
