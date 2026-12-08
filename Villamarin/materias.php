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
    <title>Innovatec - Materias</title>
</head>
<body>
    <h1>Profesor: <?php echo $profe['nombres']; ?></h1>
    <p><a href="index.php">Salir</a></p>

    <h2>Materias asignadas</h2>
    <table border="1">
        <tr>
            <th>Materia</th>
            <th>Acciones</th>
        </tr>
        <?php while ($mat = mysqli_fetch_assoc($listaMaterias)) { ?>
        <tr>
            <td><?php echo $mat['titulo']; ?></td>
            <td>
                <a href="calificar.php?prof=<?php echo $codProf; ?>&materia=<?php echo $mat['cod_materia']; ?>">Calificar</a>
                |
                <a href="listado.php?prof=<?php echo $codProf; ?>&materia=<?php echo $mat['cod_materia']; ?>">Listado de notas</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="estadistica.php?prof=<?php echo $codProf; ?>">Ver estadística por materia</a></p>
</body>
</html>
