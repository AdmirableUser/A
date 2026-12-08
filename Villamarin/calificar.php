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
$aviso = "";

if (isset($_POST['registrar'])) {
    $fallidos = 0;
    foreach ($_POST['nota1'] as $codAlu => $n1) {
        $n2 = $_POST['nota2'][$codAlu];
        if ($n1 < 1 || $n1 > 10 || $n2 < 1 || $n2 > 10) {
            $fallidos++;
        } else {
            mysqli_query($cn, "UPDATE alumnos SET nota1 = $n1, nota2 = $n2 WHERE cod_alumno = $codAlu AND cod_materia = $codMat");
        }
    }
    if ($fallidos == 0) {
        $aviso = "Notas registradas con éxito";
    } else {
        $aviso = "$fallidos alumno(s) tienen notas que no están entre 1 y 10";
    }
}

$listaAlumnos = mysqli_query($cn, "SELECT * FROM alumnos WHERE cod_materia = $codMat ORDER BY nombres");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Calificar</title>
</head>
<body>
    <h1>Ingreso de notas</h1>
    <p>Profesor: <?php echo $profe['nombres']; ?></p>
    <p>Materia: <?php echo $materia['titulo']; ?></p>
    <form method="get" action="materias.php">
        <input type="hidden" name="prof" value="<?php echo $codProf; ?>">
        <button type="submit">Regresar a materias</button>
    </form>

    <form method="post" action="calificar.php?prof=<?php echo $codProf; ?>&materia=<?php echo $codMat; ?>" onsubmit="return comprobarNotas()">
        <table border="1">
            <tr>
                <th>Alumno</th>
                <th>Primer Parcial</th>
                <th>Segundo Parcial</th>
            </tr>
            <?php while ($alu = mysqli_fetch_assoc($listaAlumnos)) { ?>
            <tr>
                <td><?php echo $alu['nombres']; ?></td>
                <td><input type="number" step="0.01" min="1" max="10" class="calif" name="nota1[<?php echo $alu['cod_alumno']; ?>]" value="<?php echo $alu['nota1']; ?>"></td>
                <td><input type="number" step="0.01" min="1" max="10" class="calif" name="nota2[<?php echo $alu['cod_alumno']; ?>]" value="<?php echo $alu['nota2']; ?>"></td>
            </tr>
            <?php } ?>
        </table>
        <p><button type="submit" name="registrar">Registrar notas</button></p>
    </form>

    <p><?php echo $aviso; ?></p>

    <script>
        function comprobarNotas() {
            var campos = document.getElementsByClassName("calif");
            for (var j = 0; j < campos.length; j++) {
                var dato = campos[j].value;
                if (dato == "" || parseFloat(dato) < 1 || parseFloat(dato) > 10) {
                    alert("Cada nota debe estar entre 1 y 10");
                    campos[j].focus();
                    return false;
                }
            }
            return true;
        }
    </script>
</body>
</html>
