<?php
include "conexion.php";
$idDocente = 0;
if (isset($_GET['docente'])) {
    $idDocente = $_GET['docente'];
}
$idCurso = 0;
if (isset($_GET['curso'])) {
    $idCurso = $_GET['curso'];
}
$resultadoDocente = mysqli_query($conexion, "SELECT * FROM docentes WHERE id = $idDocente");
$docente = mysqli_fetch_assoc($resultadoDocente);
if (!$docente) {
    header("Location: index.php");
    exit;
}
$resultadoCurso = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $idCurso AND docente_id = $idDocente");
$curso = mysqli_fetch_assoc($resultadoCurso);
if (!$curso) {
    header("Location: cursos.php?docente=$idDocente");
    exit;
}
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
    <form method="get" action="cursos.php">
        <input type="hidden" name="docente" value="<?php echo $idDocente; ?>">
        <button type="submit">Volver a mis cursos</button>
    </form>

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
            <td>
                <?php
                if ($notaFinal >= 14) {
                    echo "APROBADO";
                } elseif ($notaFinal >= 11) {
                    echo "SUPLETORIO";
                } else {
                    echo "REPROBADO";
                }
                ?>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
