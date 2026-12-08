<?php
include "conexion.php";
$mensaje = "";

if (isset($_POST['ingresar'])) {
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $clave = mysqli_real_escape_string($conexion, $_POST['clave']);
    $resultado = mysqli_query($conexion, "SELECT * FROM docentes WHERE usuario = '$usuario' AND clave = '$clave'");
    $docente = mysqli_fetch_assoc($resultado);
    if ($docente) {
        header("Location: cursos.php?docente=" . $docente['id']);
        exit;
    } else {
        $mensaje = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Iniciar sesión</title>
</head>
<body>
    <h1>Universidad Innovatec</h1>
    <h2>Inicio de sesión para docentes</h2>

    <form method="post" action="index.php" onsubmit="return validarLogin()">
        <p>Usuario: <input type="text" name="usuario" id="usuario"></p>
        <p>Contraseña: <input type="password" name="clave" id="clave"></p>
        <p><button type="submit" name="ingresar">Ingresar</button></p>
    </form>

    <p><?php echo $mensaje; ?></p>

    <script>
        function validarLogin() {
            var usuario = document.getElementById("usuario").value;
            var clave = document.getElementById("clave").value;
            if (usuario == "" || clave == "") {
                alert("Ingrese usuario y contraseña");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
