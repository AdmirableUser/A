<?php
include "conectar.php";
$codProf = 0;
if (isset($_GET['prof'])) {
    $codProf = $_GET['prof'];
}
$consultaProfe = mysqli_query($cn, "SELECT * FROM profesores WHERE cod_profesor = $codProf");
$profe = mysqli_fetch_assoc($consultaProfe);
if (!$profe) {
    header("Location: index.php");
    exit;
}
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
    <form method="get" action="index.php">
        <button type="submit">Salir</button>
    </form>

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
                <form method="get" action="calificar.php">
                    <input type="hidden" name="prof" value="<?php echo $codProf; ?>">
                    <input type="hidden" name="materia" value="<?php echo $mat['cod_materia']; ?>">
                    <button type="submit">Calificar</button>
                </form>
                <form method="get" action="listado.php">
                    <input type="hidden" name="prof" value="<?php echo $codProf; ?>">
                    <input type="hidden" name="materia" value="<?php echo $mat['cod_materia']; ?>">
                    <button type="submit">Listado de notas</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <form method="get" action="estadistica.php">
        <input type="hidden" name="prof" value="<?php echo $codProf; ?>">
        <button type="submit">Ver estadística por materia</button>
    </form>
</body>
</html>
