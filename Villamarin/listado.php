<?php
include "conectar.php";
$codProf = 0;
if (isset($_GET['prof'])) {
    $codProf = $_GET['prof'];
}
$codMat = 0;
if (isset($_GET['materia'])) {
    $codMat = $_GET['materia'];
}
$consultaProfe = mysqli_query($cn, "SELECT * FROM profesores WHERE cod_profesor = $codProf");
$profe = mysqli_fetch_assoc($consultaProfe);
if (!$profe) {
    header("Location: index.php");
    exit;
}
$consultaMateria = mysqli_query($cn, "SELECT * FROM materias WHERE cod_materia = $codMat AND cod_profesor = $codProf");
$materia = mysqli_fetch_assoc($consultaMateria);
if (!$materia) {
    header("Location: materias.php?prof=$codProf");
    exit;
}
$listaAlumnos = mysqli_query($cn, "SELECT * FROM alumnos WHERE cod_materia = $codMat ORDER BY nombres");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Listado</title>
</head>
<body>
    <h1>Listado de notas</h1>
    <p>Profesor: <?php echo $profe['nombres']; ?></p>
    <p>Materia: <?php echo $materia['titulo']; ?></p>
    <form method="get" action="materias.php">
        <input type="hidden" name="prof" value="<?php echo $codProf; ?>">
        <button type="submit">Regresar a materias</button>
    </form>

    <table border="1">
        <tr>
            <th>Estudiante</th>
            <th>Parcial 1</th>
            <th>Parcial 2</th>
            <th>Nota Final</th>
            <th>Estado</th>
        </tr>
        <?php while ($alu = mysqli_fetch_assoc($listaAlumnos)) { ?>
        <tr>
            <td><?php echo $alu['nombres']; ?></td>
            <?php if ($alu['nota1'] === null || $alu['nota2'] === null) { ?>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>SIN NOTAS</td>
            <?php } else { ?>
            <?php $promedio = $alu['nota1'] + $alu['nota2']; ?>
            <td><?php echo $alu['nota1']; ?></td>
            <td><?php echo $alu['nota2']; ?></td>
            <td><?php echo number_format($promedio, 2); ?></td>
            <td>
                <?php
                if ($promedio >= 14) {
                    echo "APROBADO";
                } elseif ($promedio >= 11) {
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
