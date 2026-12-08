<?php
include "conectar.php";
$codProf = isset($_GET['prof']) ? intval($_GET['prof']) : 0;
$codMat = isset($_GET['materia']) ? intval($_GET['materia']) : 0;
$profe = validarProfesor($cn, $codProf);
$materia = validarMateria($cn, $codMat, $codProf);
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
    <p><a href="materias.php?prof=<?php echo $codProf; ?>">Regresar a materias</a></p>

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
            <td><?php echo calcularSituacion($promedio); ?></td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
