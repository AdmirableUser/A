<?php
include "conexion.php";
$aviso = "";

if (isset($_POST['ci']) && isset($_POST['actividad'])) {
    $ci = $_POST['ci'];
    $codAct = $_POST['actividad'];
    $repetido = mysqli_query($cn, "SELECT * FROM registros WHERE ci = '$ci' AND cod_actividad = '$codAct'");
    if (mysqli_num_rows($repetido) > 0) {
        $aviso = "Ese participante ya está registrado en esa actividad";
    } else {
        $insertado = mysqli_query($cn, "INSERT INTO registros (ci, cod_actividad) VALUES ('$ci', '$codAct')");
        if ($insertado) {
            $aviso = "Registro guardado con éxito";
        } else {
            $aviso = "Ocurrió un problema al guardar el registro";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <h1>Registro de inscripción</h1>
    <p><?php echo $aviso; ?></p>

    <form method="get" action="formulario.php">
        <button type="submit">Registrar otra</button>
    </form>
    <form method="get" action="../index.html">
        <button type="submit">Regresar al inicio</button>
    </form>
</body>
</html>
