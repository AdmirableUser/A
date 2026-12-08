<?php
include "conexion.php";
$mensaje = "";

if (isset($_POST['cedula']) && isset($_POST['evento'])) {
    $cedula = $_POST['cedula'];
    $evento = $_POST['evento'];
    $existe = mysqli_query($conexion, "SELECT * FROM inscripciones WHERE cedula = '$cedula' AND evento_id = '$evento'");
    if (mysqli_num_rows($existe) > 0) {
        $mensaje = "El estudiante ya está inscrito en ese evento";
    } else {
        $guardado = mysqli_query($conexion, "INSERT INTO inscripciones (cedula, evento_id) VALUES ('$cedula', '$evento')");
        if ($guardado) {
            $mensaje = "Inscripción registrada correctamente";
        } else {
            $mensaje = "No se pudo registrar la inscripción";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inscripción</title>
</head>
<body>
    <h1>Resultado de la inscripción</h1>
    <p><?php echo $mensaje; ?></p>

    <form method="get" action="index.php">
        <button type="submit">Volver</button>
    </form>
</body>
</html>
