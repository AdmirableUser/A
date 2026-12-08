<?php
include "conexion.php";
$idDocente = 0;
if (isset($_GET['docente'])) {
    $idDocente = $_GET['docente'];
}
$resultadoDocente = mysqli_query($conexion, "SELECT * FROM docentes WHERE id = $idDocente");
$docente = mysqli_fetch_assoc($resultadoDocente);
if (!$docente) {
    header("Location: index.php");
    exit;
}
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
    <form method="get" action="cursos.php">
        <input type="hidden" name="docente" value="<?php echo $idDocente; ?>">
        <button type="submit">Volver a mis cursos</button>
    </form>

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
                $notaFinal = $estudiante['parcial1'] + $estudiante['parcial2'];
                if ($notaFinal >= 14) {
                    $aprobados++;
                } elseif ($notaFinal >= 11) {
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
