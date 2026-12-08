<?php
include "conectar.php";
$codProf = isset($_GET['prof']) ? intval($_GET['prof']) : 0;
$profe = validarProfesor($cn, $codProf);
$listaMaterias = mysqli_query($cn, "SELECT * FROM materias WHERE cod_profesor = $codProf");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Estadística</title>
</head>
<body>
    <h1>Estadística por materia</h1>
    <p>Profesor: <?php echo $profe['nombres']; ?></p>
    <p><a href="materias.php?prof=<?php echo $codProf; ?>">Regresar a materias</a></p>

    <table border="1">
        <tr>
            <th>Curso</th>
            <th>Aprobados</th>
            <th>Supletorio</th>
            <th>Reprobados</th>
        </tr>
        <?php while ($mat = mysqli_fetch_assoc($listaMaterias)) { ?>
        <?php
            $totalAprob = 0;
            $totalSupl = 0;
            $totalReprob = 0;
            $listaAlumnos = mysqli_query($cn, "SELECT * FROM alumnos WHERE cod_materia = " . $mat['cod_materia'] . " AND nota1 IS NOT NULL AND nota2 IS NOT NULL");
            while ($alu = mysqli_fetch_assoc($listaAlumnos)) {
                $situacion = calcularSituacion($alu['nota1'] + $alu['nota2']);
                if ($situacion == "APROBADO") {
                    $totalAprob++;
                } elseif ($situacion == "SUPLETORIO") {
                    $totalSupl++;
                } else {
                    $totalReprob++;
                }
            }
        ?>
        <tr>
            <td><?php echo $mat['titulo']; ?></td>
            <td><?php echo $totalAprob; ?></td>
            <td><?php echo $totalSupl; ?></td>
            <td><?php echo $totalReprob; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
