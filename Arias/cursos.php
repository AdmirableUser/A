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
    <title>Innovatec - Mis cursos</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $docente['nombre']; ?></h1>
    <form method="get" action="index.php">
        <button type="submit">Cerrar sesión</button>
    </form>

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
                <form method="get" action="notas.php">
                    <input type="hidden" name="docente" value="<?php echo $idDocente; ?>">
                    <input type="hidden" name="curso" value="<?php echo $curso['id']; ?>">
                    <button type="submit">Registrar notas</button>
                </form>
                <form method="get" action="reporte.php">
                    <input type="hidden" name="docente" value="<?php echo $idDocente; ?>">
                    <input type="hidden" name="curso" value="<?php echo $curso['id']; ?>">
                    <button type="submit">Ver reporte</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <form method="get" action="resumen.php">
        <input type="hidden" name="docente" value="<?php echo $idDocente; ?>">
        <button type="submit">Ver resumen por curso</button>
    </form>
</body>
</html>
